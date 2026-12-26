<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\SocialPlatformQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%social_platform}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property string $code
 * @property string $title
 * @property string|null $url
 * @property int|null $sequence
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
 * @property \common\models\project\OfficeSocialAccount[] $officeSocialAccounts
 * @property \common\models\project\Office[] $offices
 * @property \common\models\project\Staff[] $staff
 * @property \common\models\project\StaffSocialAccount[] $staffSocialAccounts
 */
class SocialPlatform extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%social_platform}}';
    }

    public function rules(): array
    {
        return [
            [['sequence'], 'default', 'value' => 0],
            [['url'], 'default', 'value' => null],
            [['code', 'title'], 'required'],
            [['sequence'], 'integer'],
            [['code'], 'string', 'max' => 50],
            [['title'], 'string', 'max' => 100],
            [['url'], 'string', 'max' => 255],
            [['code'], 'unique', 'filter' => static fn (\yii\db\ActiveQuery $query) => $query->withDeleted()],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'code' => Yii::t('common', 'Code'),
            'title' => Yii::t('common', 'Title'),
            'url' => Yii::t('common', 'Url'),
            'sequence' => Yii::t('common', 'Sequence'),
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

    public static function find(): SocialPlatformQuery
    {
        return new SocialPlatformQuery(static::class);
    }

    public function getAuthorSocialAccounts(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\AuthorSocialAccount::class, ['platform_id' => 'id']);
    }

    public function getAuthors(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\Author::class, ['id' => 'author_id'])->viaTable('{{%author_social_account}}', ['platform_id' => 'id']);
    }

    public function getOfficeSocialAccounts(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\OfficeSocialAccount::class, ['platform_id' => 'id']);
    }

    public function getOffices(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\Office::class, ['id' => 'office_id'])->viaTable('{{%office_social_account}}', ['platform_id' => 'id']);
    }

    public function getStaff(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\Staff::class, ['id' => 'staff_id'])->viaTable('{{%staff_social_account}}', ['platform_id' => 'id']);
    }

    public function getStaffSocialAccounts(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\StaffSocialAccount::class, ['platform_id' => 'id']);
    }
}
