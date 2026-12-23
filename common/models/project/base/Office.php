<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\OfficeQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%office}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property string|null $unique_id
 * @property string|null $title
 * @property string|null $phone_number
 * @property string|null $fax_number
 * @property string|null $email
 * @property string|null $web
 * @property string|null $address
 * @property string|null $latitude
 * @property string|null $longitude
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
 * @property \common\models\project\AuthorSocialAccount[] $authorSocialAccounts
 * @property \common\models\project\Author[] $authors
 * @property \common\models\project\DocumentCategory[] $documentCategories
 * @property \common\models\project\Document[] $documents
 * @property \common\models\project\JobTitle[] $jobTitles
 * @property \common\models\project\OfficeSocialAccount[] $officeSocialAccounts
 * @property \common\models\project\SocialPlatform[] $platforms
 * @property \common\models\project\Staff[] $staff
 * @property \common\models\project\StaffSocialAccount[] $staffSocialAccounts
 */
class Office extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%office}}';
    }

    public function rules(): array
    {
        return [
            [['unique_id', 'title', 'phone_number', 'fax_number', 'email', 'web', 'address', 'latitude', 'longitude', 'description'], 'default', 'value' => null],
            [['description'], 'string'],
            [['unique_id'], 'string', 'max' => 15],
            [['title', 'phone_number', 'fax_number', 'email', 'web', 'address', 'latitude', 'longitude'], 'string', 'max' => 100],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'unique_id' => Yii::t('common', 'Unique ID'),
            'title' => Yii::t('common', 'Title'),
            'phone_number' => Yii::t('common', 'Phone Number'),
            'fax_number' => Yii::t('common', 'Fax Number'),
            'email' => Yii::t('common', 'Email'),
            'web' => Yii::t('common', 'Web'),
            'address' => Yii::t('common', 'Address'),
            'latitude' => Yii::t('common', 'Latitude'),
            'longitude' => Yii::t('common', 'Longitude'),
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

    public static function find(): OfficeQuery
    {
        return new OfficeQuery(static::class);
    }

    public function getAuthorSocialAccounts(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\AuthorSocialAccount::class, ['office_id' => 'id']);
    }

    public function getAuthors(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\Author::class, ['office_id' => 'id']);
    }

    public function getDocumentCategories(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\DocumentCategory::class, ['office_id' => 'id']);
    }

    public function getDocuments(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\Document::class, ['office_id' => 'id']);
    }

    public function getJobTitles(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\JobTitle::class, ['office_id' => 'id']);
    }

    public function getOfficeSocialAccounts(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\OfficeSocialAccount::class, ['office_id' => 'id']);
    }

    public function getPlatforms(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\SocialPlatform::class, ['id' => 'platform_id'])->viaTable('{{%office_social_account}}', ['office_id' => 'id']);
    }

    public function getStaff(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\Staff::class, ['office_id' => 'id']);
    }

    public function getStaffSocialAccounts(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\StaffSocialAccount::class, ['office_id' => 'id']);
    }
}
