<?php

namespace backend\controllers;

use common\base\BaseActiveRecord;
use common\base\BaseController;
use common\models\FileStorageItem;
use common\models\project\Article;
use common\validators\UploadRules;
use RuntimeException;
use trntv\filekit\actions\DeleteAction;
use trntv\filekit\actions\UploadAction;
use Yii;
use yii\base\InlineAction;
use yii\db\ActiveRecord;
use yii\db\StaleObjectException;
use yii\helpers\Html;
use yii\web\BadRequestHttpException;
use yii\web\ConflictHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\MethodNotAllowedHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\widgets\ActiveForm;

/** Shared request handling for the ported News forms and actions. */
abstract class ProjectContentController extends BaseController
{
    protected const PERMISSION_PREFIX = '';
    protected const INDEX_CREATES = false;
    protected const UPLOAD_FIELDS = [];
    protected const UPLOAD_MODEL = null;

    public function createAction($id)
    {
        if (static::INDEX_CREATES && ($id === 'create'
            || (($id === '' || $id === 'index') && Yii::$app->request->isPost))) {
            return new InlineAction('create', $this, 'actionIndex');
        }

        return parent::createAction($id);
    }

    public function canAccess(string $permission, ?ActiveRecord $model = null): bool
    {
        return Yii::$app->user->can($permission, $model === null ? [] : ['model' => $model]);
    }

    public function canAction(string $action, ?ActiveRecord $model = null): bool
    {
        if (static::PERMISSION_PREFIX === '') {
            // The legacy image widget uses the backend's existing admission rules.
            return $this->canAccess('manager') || $this->canAccess('administrator');
        }

        return $this->canAccess(static::PERMISSION_PREFIX . '.' . $action, $model);
    }

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        $request = Yii::$app->request;
        if (str_starts_with($action->id, 'upload')) {
            $isDelete = $action->id === 'upload-delete';
            $method = $isDelete ? 'DELETE' : 'POST';
            if ($request->method !== $method) {
                Yii::$app->response->headers->set('Allow', $method);
                throw new MethodNotAllowedHttpException();
            }
            if ($request->get('upload-path') !== null) {
                throw new BadRequestHttpException('The upload directory is configured by the server.');
            }
            $id = $request->get('id');
            if ($id !== null && (!is_scalar($id) || !ctype_digit((string) $id) || (int) $id < 1)) {
                throw new BadRequestHttpException('Invalid record ID.');
            }
            $model = null;
            if (!$isDelete && $id !== null && static::UPLOAD_MODEL !== null) {
                $class = static::UPLOAD_MODEL;
                $model = $class::findOne((int) $id);
                if ($model === null) {
                    throw new NotFoundHttpException();
                }
            }
            $allowed = $isDelete ? $this->canAction('create') || $this->canAction('update')
                : ($id === null ? $this->canAction('create') : $this->canAction('update', $model));
            if (!$allowed) {
                throw new ForbiddenHttpException();
            }

            return true;
        }

        $permission = $action->id === 'download' ? 'view' : $action->id;
        if (static::PERMISSION_PREFIX === '') {
            if (!$this->canAction($permission)) {
                throw new ForbiddenHttpException();
            }
        } else {
            $this->checkAccess(static::PERMISSION_PREFIX . '.' . $permission);
        }
        if (static::INDEX_CREATES && $action->id === 'create' && !$this->canAction('index')) {
            throw new ForbiddenHttpException();
        }

        return true;
    }

    public function actions(): array
    {
        if (static::UPLOAD_FIELDS === []) {
            return [];
        }

        $base = [
            'class' => UploadAction::class,
            'deleteRoute' => 'upload-delete',
            'sessionKey' => $this->uploadSessionKey(),
            'uploadPath' => 'project/' . $this->id,
            'disableCsrf' => false,
        ];
        $actions = [
            'upload-delete' => ['class' => DeleteAction::class, 'sessionKey' => $this->uploadSessionKey()],
        ];
        if (array_intersect(static::UPLOAD_FIELDS, ['image', 'thumbnail'])) {
            $rules = UploadRules::images();
            if (static::PERMISSION_PREFIX !== '') {
                $rules[0]['maxSize'] = $this->id === 'article' ? 500000 : 5000000;
            }
            $actions['upload-image'] = $base + ['validationRules' => $rules];
            if ($this->id === 'widget-image') {
                $actions['upload-image']['saveConfig'] = [
                    'visibility' => 'public',
                    'directory_visibility' => 'public',
                ];
            }
        }
        if (array_intersect(static::UPLOAD_FIELDS, ['attachments', 'documentFile'])) {
            $rules = UploadRules::attachments();
            $rules[0]['maxSize'] = $this->id === 'article' ? 1000000 : 5000000;
            $actions['upload'] = $base + ['validationRules' => $rules];
        }
        if ($this->id === 'article') {
            $actions['upload-imperavi'] = array_replace($base, [
                'multiple' => false,
                'responseUrlParam' => 'filelink',
                'sessionKey' => $this->uploadSessionKey() . ':editor',
                'validationRules' => UploadRules::images(),
            ]);
        }
        return $actions;
    }

    protected function saveRecord(ActiveRecord $model, array $fixed = []): bool
    {
        $request = Yii::$app->request;
        if (!$request->isPost) {
            return false;
        }

        $expectedVersion = null;
        if (!$model->isNewRecord && $model instanceof BaseActiveRecord) {
            $expectedVersion = $this->requireExpectedVersion($model, $request->post('verlock'));
        }

        $data = $request->post($model->formName());
        if (!is_array($data)) {
            return false;
        }
        $accepted = $this->prepareUploads($model, $data);
        $model->load(array_replace($data, $fixed), '');

        if ($request->isAjax && !$request->isPjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            Yii::$app->response->data = ActiveForm::validate($model);
            Yii::$app->end();
        }

        try {
            $saved = $model instanceof Article && $expectedVersion !== null
                ? $model->saveWithExpectedVersion($expectedVersion)
                : $model->save();
        } catch (StaleObjectException $exception) {
            throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'), 0, $exception);
        } catch (RuntimeException $exception) {
            if (!($model instanceof Article)) {
                throw $exception;
            }
            Yii::warning($exception, __METHOD__);
            $model->addError('attachments', Yii::t('backend', 'The article and its related items could not be saved.'));
            return false;
        }
        if (!$saved) {
            return false;
        }

        if ($accepted !== []) {
            $key = $this->uploadSessionKey();
            Yii::$app->session->set($key, array_values(array_diff(Yii::$app->session->get($key, []), $accepted)));
        }

        return true;
    }

    protected function deleteRecord(ActiveRecord $model): void
    {
        if ($model instanceof BaseActiveRecord) {
            $this->requireExpectedVersion($model, Yii::$app->request->post('verlock'));
        }

        try {
            if ($model->delete() !== 1) {
                throw new ConflictHttpException(Yii::t('common', 'The record could not be deleted. Reload the page.'));
            }
        } catch (StaleObjectException $exception) {
            throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'), 0, $exception);
        }
    }

    protected function checkRecordAccess(ActiveRecord $model): void
    {
        $permission = $this->action->id === 'download' ? 'view' : $this->action->id;
        if (!$this->canAction($permission, $model)) {
            throw new ForbiddenHttpException();
        }
    }

    private function uploadSessionKey(): string
    {
        return 'project-upload:' . Yii::$app->user->id . ':' . $this->id;
    }

    private function prepareUploads(ActiveRecord $model, array &$data): array
    {
        if (static::UPLOAD_FIELDS === []) {
            return [];
        }

        foreach (['path', 'base_url', 'type', 'mime_type', 'size', 'name', 'thumbnail_path', 'thumbnail_base_url'] as $field) {
            unset($data[$field]);
        }
        $pending = Yii::$app->session->get($this->uploadSessionKey(), []);
        $accepted = [];
        foreach (static::UPLOAD_FIELDS as $field) {
            if (!array_key_exists($field, $data)) {
                continue;
            }
            $multiple = $field === 'attachments';
            $input = $data[$field];
            if ($input === '' || $input === null || $input === []) {
                $data[$field] = $multiple ? [] : null;
                continue;
            }
            if (!is_array($input) || ($multiple && count($input) > 2)) {
                throw new BadRequestHttpException('Invalid upload metadata.');
            }
            $files = $multiple ? $input : [$input];
            $current = $multiple ? $model->$field : [$model->$field];
            $stored = [];
            foreach ($current as $file) {
                if (is_array($file) && isset($file['path'])) {
                    $stored[$file['path']] = $file;
                }
            }
            $normalized = [];
            foreach ($files as $file) {
                $path = is_array($file) ? ($file['path'] ?? null) : null;
                if (!is_string($path) || $path === '') {
                    throw new BadRequestHttpException('Invalid upload metadata.');
                }
                if (isset($stored[$path])) {
                    $metadata = $stored[$path];
                } else {
                    if (!in_array($path, $pending, true) || in_array($path, $accepted, true)) {
                        throw new BadRequestHttpException('Select a file uploaded for this form.');
                    }
                    $record = FileStorageItem::findOne(['component' => 'fileStorage', 'path' => $path]);
                    if ($record === null) {
                        throw new BadRequestHttpException('The selected upload is unavailable.');
                    }
                    $name = $file['name'] ?? basename($path);
                    $name = is_string($name) ? Html::decode($name) : '';
                    if (preg_match('/[\x00-\x1f\x7f]/', $name) || UploadRules::isExecutableName($name)
                        || strcasecmp(pathinfo($name, PATHINFO_EXTENSION), pathinfo($path, PATHINFO_EXTENSION)) !== 0) {
                        throw new BadRequestHttpException('Invalid upload filename.');
                    }
                    if (in_array($field, ['image', 'thumbnail'], true)
                        && !in_array($record->type, UploadRules::IMAGE_MIME_TYPES, true)) {
                        throw new BadRequestHttpException('Select a supported image.');
                    }
                    $metadata = [
                        'path' => $record->path,
                        'base_url' => $record->base_url,
                        'type' => $record->type,
                        'size' => $record->size,
                        'name' => basename($name),
                    ];
                    $accepted[] = $path;
                }
                if ($multiple) {
                    $metadata['order'] = count($normalized);
                }
                $normalized[] = $metadata;
            }
            $data[$field] = $multiple ? $normalized : $normalized[0];
        }
        return $accepted;
    }
}
