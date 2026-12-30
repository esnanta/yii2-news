<?php

namespace common\behaviors;

use Throwable;
use Yii;
use yii\db\ActiveRecord;
use yii\db\Connection;
use yii\db\Query;

use common\base\BaseActiveRecord;


/** Reuse filekit metadata and storage while keeping file cleanup outside database rollbacks. */
class UploadBehavior extends \trntv\filekit\behaviors\UploadBehavior
{
    private mixed $loadedInput = null;

    public function events(): array
    {
        if ($this->multiple) {
            // The owning model coordinates attachment writes within its database transaction.
            return [ActiveRecord::EVENT_AFTER_FIND => 'afterFindMultiple'];
        }

        $events = parent::events();
        unset($events[ActiveRecord::EVENT_AFTER_VALIDATE]);
        $events[ActiveRecord::EVENT_BEFORE_VALIDATE] = 'applyInput';
        $events[ActiveRecord::EVENT_BEFORE_INSERT] = 'applyInput';
        return $events;
    }

    public function afterFindSingle(): void
    {
        parent::afterFindSingle();
        $this->loadedInput = $this->owner->{$this->attribute};
    }

    public function applyInput(): void
    {
        $input = $this->owner->{$this->attribute};
        if ($input !== $this->loadedInput && (is_array($input) || $input === null || $input === '')) {
            $this->loadModel($this->owner, $input ?: []);
        }
    }

    public function beforeUpdateSingle(): void
    {
        $this->applyInput();
        parent::beforeUpdateSingle();
    }

    public function afterUpdateSingle(): void
    {
        parent::afterUpdateSingle();
        $this->loadedInput = $this->owner->{$this->attribute};
    }

    public function afterDelete(): void
    {
        // Versioned records retain their files so a soft-deleted record can be restored.
        if (!($this->owner instanceof BaseActiveRecord)) {
            parent::afterDelete();
        }
    }

    protected function deleteFiles(): true
    {
        $path = $this->deletePaths;
        if (!is_string($path) || $path === '') {
            return true;
        }

        $db = $this->owner::getDb();
        $table = $this->owner::tableName();
        $column = $this->pathAttribute;
        $delete = function () use ($db, $table, $column, $path): void {
            try {
                if (!new Query()->from($table)->where([$column => $path])->exists($db)
                    && !$this->getStorage()->delete($path)) {
                    Yii::warning('Could not remove an obsolete uploaded file.', __METHOD__);
                }
            } catch (Throwable $exception) {
                Yii::warning($exception->getMessage(), __METHOD__);
            }
        };

        if ($db->getTransaction() === null) {
            $delete();
            return true;
        }

        $detach = static function () use ($db, &$commit, &$rollback): void {
            $db->off(Connection::EVENT_COMMIT_TRANSACTION, $commit);
            $db->off(Connection::EVENT_ROLLBACK_TRANSACTION, $rollback);
        };
        $commit = static function () use ($detach, $delete): void {
            $detach();
            $delete();
        };
        $rollback = $detach;
        $db->on(Connection::EVENT_COMMIT_TRANSACTION, $commit);
        $db->on(Connection::EVENT_ROLLBACK_TRANSACTION, $rollback);

        return true;
    }
}
