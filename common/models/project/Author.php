<?php

namespace common\models\project;

use common\models\project\base\Author as BaseAuthor;
use common\models\project\behaviors\UploadBehavior;

class Author extends BaseAuthor
{
    public array|string|null $image = null;

    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'photoUpload' => [
                'class' => UploadBehavior::class,
                'attribute' => 'image',
                'pathAttribute' => 'path',
                'baseUrlAttribute' => 'base_url',
                'typeAttribute' => 'type',
                'sizeAttribute' => 'size',
                'nameAttribute' => 'name',
            ],
        ]);
    }

    public function rules(): array
    {
        return [...parent::rules(),
            [['image'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return array_replace(parent::attributeLabels(), [
            'id' => \Yii::t('common', 'ID'),
            'office_id' => \Yii::t('common', 'Office'),
            'title' => \Yii::t('common', 'Title'),
            'phone_number' => \Yii::t('common', 'Phone Number'),
            'email' => \Yii::t('common', 'Email'),
            'base_url' => \Yii::t('common', 'Base Url'),
            'path' => \Yii::t('common', 'Path'),
            'name' => \Yii::t('common', 'Name'),
            'type' => \Yii::t('common', 'Type'),
            'size' => \Yii::t('common', 'Size'),
            'address' => \Yii::t('common', 'Address'),
            'description' => \Yii::t('common', 'Description'),
            'is_deleted' => \Yii::t('common', 'Is Deleted'),
            'verlock' => \Yii::t('common', 'Verlock'),
            'uuid' => \Yii::t('common', 'Uuid'),
        ]);
    }

    public function getUrl(): string
    {
        return $this->base_url.'/'.$this->path;
    }

    public function getPublicIdentity(): string
    {
        if ($this->title) {
            return $this->title;
        }

        return (string) $this->email;
    }
}
