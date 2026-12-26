<?php

namespace common\models\project;

use common\models\project\base\StaffSocialAccount as BaseStaffSocialAccount;

class StaffSocialAccount extends BaseStaffSocialAccount
{
    public const FLAG_NO = 2;
    public const FLAG_YES = 1;

    public static function primaryOptions(): array
    {
        return [
            self::FLAG_NO => \Yii::t('common', 'No'),
            self::FLAG_YES => \Yii::t('common', 'Yes'),
        ];
    }

    public static function visibleOptions(): array
    {
        return [
            self::FLAG_NO => \Yii::t('common', 'No'),
            self::FLAG_YES => \Yii::t('common', 'Yes'),
        ];
    }

    public function rules(): array
    {
        $rules = parent::rules();
        foreach ($rules as &$rule) {
            if ($rule[0] === ['staff_id', 'platform_id'] && $rule[1] === 'unique') {
                $rule['message'] = 'The combination of Staff ID and Platform ID has already been taken.';
            }
        }
        unset($rule);
        $rules[] = [['platform_id'], 'required'];
        return $rules;
    }

    public function attributeLabels(): array
    {
        return array_replace(parent::attributeLabels(), [
            'id' => \Yii::t('common', 'ID'),
            'office_id' => \Yii::t('common', 'Office'),
            'staff_id' => \Yii::t('common', 'Staff'),
            'platform_id' => \Yii::t('common', 'Platform'),
            'title' => \Yii::t('common', 'Username'),
            'profile_url' => \Yii::t('common', 'Profile Url'),
            'is_primary' => \Yii::t('common', 'Is Primary'),
            'is_visible' => \Yii::t('common', 'Is Visible'),
            'sequence' => \Yii::t('common', 'Sequence'),
            'description' => \Yii::t('common', 'Description'),
            'is_deleted' => \Yii::t('common', 'Is Deleted'),
            'verlock' => \Yii::t('common', 'Verlock'),
            'uuid' => \Yii::t('common', 'Uuid'),
        ]);
    }
}
