<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\AuthorSocialAccountQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%author_social_account}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property int|null $author_id
 * @property int|null $platform_id
 * @property string|null $title
 * @property string|null $profile_url
 * @property int|null $is_primary
 * @property int|null $is_visible
 * @property int|null $sequence
 * @property string|null $description
 * @property string $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int $is_deleted
 * @property string|null $deleted_at
 * @property int|null $deleted_by
 * @property int $verlock
 * @property string $uuid
 * @property \common\models\project\Author|null $author
 * @property \common\models\project\Office|null $office
 * @property \common\models\project\SocialPlatform|null $platform
 */
class AuthorSocialAccount extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%author_social_account}}';
    }

    public function rules(): array
    {
        return [
            [['is_primary'], 'default', 'value' => 0],
            [['is_visible'], 'default', 'value' => 1],
            [['sequence'], 'default', 'value' => 0],
            [['office_id', 'author_id', 'platform_id', 'title', 'profile_url', 'description'], 'default', 'value' => null],
            [['office_id', 'author_id', 'platform_id', 'is_primary', 'is_visible', 'sequence'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['profile_url'], 'string', 'max' => 500],
            [['author_id', 'platform_id'], 'unique', 'targetAttribute' => ['author_id', 'platform_id'], 'filter' => static fn (\yii\db\ActiveQuery $query) => $query->withDeleted()],
            [['author_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Author::class, 'targetAttribute' => ['author_id' => 'id']],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Office::class, 'targetAttribute' => ['office_id' => 'id']],
            [['platform_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\SocialPlatform::class, 'targetAttribute' => ['platform_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'office_id' => Yii::t('common', 'Office ID'),
            'author_id' => Yii::t('common', 'Author ID'),
            'platform_id' => Yii::t('common', 'Platform ID'),
            'title' => Yii::t('common', 'Title'),
            'profile_url' => Yii::t('common', 'Profile Url'),
            'is_primary' => Yii::t('common', 'Is Primary'),
            'is_visible' => Yii::t('common', 'Is Visible'),
            'sequence' => Yii::t('common', 'Sequence'),
            'description' => Yii::t('common', 'Description'),
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
            'created_by' => Yii::t('common', 'Created By'),
            'updated_by' => Yii::t('common', 'Updated By'),
            'is_deleted' => Yii::t('common', 'Is Deleted'),
            'deleted_at' => Yii::t('common', 'Deleted At'),
            'deleted_by' => Yii::t('common', 'Deleted By'),
            'verlock' => Yii::t('common', 'Verlock'),
            'uuid' => Yii::t('common', 'Uuid'),
        ];
    }

    public static function find(): AuthorSocialAccountQuery
    {
        return new AuthorSocialAccountQuery(static::class);
    }

    public function getAuthor(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Author::class, ['id' => 'author_id']);
    }

    public function getOffice(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Office::class, ['id' => 'office_id']);
    }

    public function getPlatform(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\SocialPlatform::class, ['id' => 'platform_id']);
    }
}
