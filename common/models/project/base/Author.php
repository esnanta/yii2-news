<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\AuthorQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%author}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property string|null $title
 * @property string|null $phone_number
 * @property string|null $email
 * @property string|null $base_url
 * @property string|null $path
 * @property string|null $name
 * @property string|null $type
 * @property int|null $size
 * @property string|null $address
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
 * @property \common\models\project\Article[] $articles
 * @property \common\models\project\AuthorSocialAccount[] $authorSocialAccounts
 * @property \common\models\project\Office|null $office
 * @property \common\models\project\SocialPlatform[] $platforms
 */
class Author extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%author}}';
    }

    public function rules(): array
    {
        return [
            [['office_id', 'title', 'phone_number', 'email', 'base_url', 'path', 'name', 'type', 'size', 'address', 'description'], 'default', 'value' => null],
            [['office_id', 'size'], 'integer'],
            [['address', 'description'], 'string'],
            [['title', 'email'], 'string', 'max' => 100],
            [['phone_number'], 'string', 'max' => 50],
            [['base_url', 'path', 'name', 'type'], 'string', 'max' => 255],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Office::class, 'targetAttribute' => ['office_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'office_id' => Yii::t('common', 'Office ID'),
            'title' => Yii::t('common', 'Title'),
            'phone_number' => Yii::t('common', 'Phone Number'),
            'email' => Yii::t('common', 'Email'),
            'base_url' => Yii::t('common', 'Base Url'),
            'path' => Yii::t('common', 'Path'),
            'name' => Yii::t('common', 'Name'),
            'type' => Yii::t('common', 'Type'),
            'size' => Yii::t('common', 'Size'),
            'address' => Yii::t('common', 'Address'),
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

    public static function find(): AuthorQuery
    {
        return new AuthorQuery(static::class);
    }

    public function getArticles(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\Article::class, ['author_id' => 'id']);
    }

    public function getAuthorSocialAccounts(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\AuthorSocialAccount::class, ['author_id' => 'id']);
    }

    public function getOffice(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Office::class, ['id' => 'office_id']);
    }

    public function getPlatforms(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\SocialPlatform::class, ['id' => 'platform_id'])->viaTable('{{%author_social_account}}', ['author_id' => 'id']);
    }
}
