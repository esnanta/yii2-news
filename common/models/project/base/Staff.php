<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\StaffQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%staff}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property int|null $job_title_id
 * @property string|null $title
 * @property string $initial
 * @property string|null $identity_number
 * @property string|null $phone_number
 * @property int|null $gender
 * @property int|null $status
 * @property string|null $address
 * @property string|null $base_url
 * @property string|null $path
 * @property string|null $name
 * @property string|null $type
 * @property int|null $size
 * @property string|null $email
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
 * @property \common\models\project\JobTitle|null $jobTitle
 * @property \common\models\project\Office|null $office
 * @property \common\models\project\SocialPlatform[] $platforms
 * @property \common\models\project\StaffSocialAccount[] $staffSocialAccounts
 */
class Staff extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%staff}}';
    }

    public function rules(): array
    {
        return [
            [['office_id', 'job_title_id', 'title', 'identity_number', 'phone_number', 'gender', 'status', 'address', 'base_url', 'path', 'name', 'type', 'size', 'email', 'description'], 'default', 'value' => null],
            [['office_id', 'job_title_id', 'gender', 'status', 'size'], 'integer'],
            [['initial'], 'required'],
            [['address', 'description'], 'string'],
            [['title', 'identity_number', 'email'], 'string', 'max' => 100],
            [['initial'], 'string', 'max' => 10],
            [['phone_number'], 'string', 'max' => 50],
            [['base_url', 'path', 'name', 'type'], 'string', 'max' => 255],
            [['job_title_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\JobTitle::class, 'targetAttribute' => ['job_title_id' => 'id']],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Office::class, 'targetAttribute' => ['office_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'office_id' => Yii::t('common', 'Office ID'),
            'job_title_id' => Yii::t('common', 'Job Title ID'),
            'title' => Yii::t('common', 'Title'),
            'initial' => Yii::t('common', 'Initial'),
            'identity_number' => Yii::t('common', 'Identity Number'),
            'phone_number' => Yii::t('common', 'Phone Number'),
            'gender' => Yii::t('common', 'Gender'),
            'status' => Yii::t('common', 'Status'),
            'address' => Yii::t('common', 'Address'),
            'base_url' => Yii::t('common', 'Base Url'),
            'path' => Yii::t('common', 'Path'),
            'name' => Yii::t('common', 'Name'),
            'type' => Yii::t('common', 'Type'),
            'size' => Yii::t('common', 'Size'),
            'email' => Yii::t('common', 'Email'),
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

    public static function find(): StaffQuery
    {
        return new StaffQuery(static::class);
    }

    public function getJobTitle(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\JobTitle::class, ['id' => 'job_title_id']);
    }

    public function getOffice(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Office::class, ['id' => 'office_id']);
    }

    public function getPlatforms(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\SocialPlatform::class, ['id' => 'platform_id'])->viaTable('{{%staff_social_account}}', ['staff_id' => 'id']);
    }

    public function getStaffSocialAccounts(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\StaffSocialAccount::class, ['staff_id' => 'id']);
    }
}
