<?php

namespace common\models\project;

use common\models\project\base\Document as BaseDocument;
use common\models\project\behaviors\UploadBehavior;

class Document extends BaseDocument
{
    public const FLAG_NO = 2;
    public const FLAG_YES = 1;

    public const TYPE_IMAGE = 1;
    public const TYPE_OFFICE_DOCUMENT = 2;
    public const TYPE_PDF = 3;

    private const IMAGE_UPLOAD_EXTENSIONS = ['jpg', 'jpeg', 'png'];
    private const OFFICE_DOCUMENT_UPLOAD_EXTENSIONS = ['doc', 'docx', 'xlsx'];
    private const PDF_UPLOAD_EXTENSIONS = ['pdf'];
    private const UPLOAD_EXTENSIONS_BY_TYPE = [
        self::TYPE_IMAGE => self::IMAGE_UPLOAD_EXTENSIONS,
        self::TYPE_OFFICE_DOCUMENT => self::OFFICE_DOCUMENT_UPLOAD_EXTENSIONS,
        self::TYPE_PDF => self::PDF_UPLOAD_EXTENSIONS,
    ];

    public array|string|null $documentFile = null;

    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'documentUpload' => [
                'class' => UploadBehavior::class,
                'attribute' => 'documentFile',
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
            [['documentFile'], 'required', 'when' => static fn (self $model): bool =>
                $model->isNewRecord && empty($model->path)],
            [['documentFile'], 'validateDocumentFileType'],
            [['title'], 'required'],
        ];
    }

    public function attributeLabels(): array
    {
        return array_replace(parent::attributeLabels(), [
            'id' => \Yii::t('common', 'ID'),
            'office_id' => \Yii::t('common', 'Office'),
            'is_visible' => \Yii::t('common', 'Is Visible'),
            'category_id' => \Yii::t('common', 'Category'),
            'document_type' => \Yii::t('common', 'Document Type'),
            'title' => \Yii::t('common', 'Title'),
            'date_issued' => \Yii::t('common', 'Date Issued'),
            'base_url' => \Yii::t('common', 'Base Url'),
            'path' => \Yii::t('common', 'Path'),
            'name' => \Yii::t('common', 'Name'),
            'type' => \Yii::t('common', 'Type'),
            'size' => \Yii::t('common', 'Size'),
            'view_count' => \Yii::t('common', 'View Count'),
            'download_count' => \Yii::t('common', 'Download Count'),
            'description' => \Yii::t('common', 'Description'),
            'is_deleted' => \Yii::t('common', 'Is Deleted'),
            'verlock' => \Yii::t('common', 'Verlock'),
            'uuid' => \Yii::t('common', 'Uuid'),
        ]);
    }

    public static function visibleOptions(): array
    {
        return [
            self::FLAG_NO => \Yii::t('common', 'Private'),
            self::FLAG_YES => \Yii::t('common', 'Public'),
        ];
    }

    public static function documentTypeOptions(): array
    {
        return [
            self::TYPE_IMAGE => \Yii::t('common', 'Image'),
            self::TYPE_OFFICE_DOCUMENT => \Yii::t('common', 'Office Document'),
            self::TYPE_PDF => \Yii::t('common', 'PDF'),
        ];
    }

    public static function allowedUploadExtensionsByType(?int $documentType): array
    {
        if (null === $documentType) {
            return [];
        }

        return self::UPLOAD_EXTENSIONS_BY_TYPE[$documentType] ?? [];
    }

    public static function allowedUploadExtensions(): array
    {
        $extensions = [];

        foreach (self::UPLOAD_EXTENSIONS_BY_TYPE as $typeExtensions) {
            $extensions = array_merge($extensions, $typeExtensions);
        }

        return array_values(array_unique($extensions));
    }

    public static function uploadAcceptFileTypesRegex(): string
    {
        $extensions = implode('|', self::allowedUploadExtensions());

        return '/(\.|\/)('.$extensions.')$/i';
    }

    public function validateDocumentFileType(string $attribute): void
    {
        $fileName = null;
        $fileData = $this->{$attribute};
        if (is_array($fileData)) {
            $fileName = $fileData['name'] ?? null;
        } elseif (is_string($fileData)) {
            $fileName = $fileData;
        }

        if (!is_string($fileName) || '' === trim($fileName)) {
            return;
        }

        $extension = strtolower((string) pathinfo($fileName, PATHINFO_EXTENSION));
        if ('' === $extension) {
            return;
        }

        if (!in_array($extension, self::allowedUploadExtensions(), true)) {
            $this->addError(
                $attribute,
                \Yii::t('common', 'Document must be a file of type: {types}.', [
                    'types' => strtoupper(implode(', ', self::allowedUploadExtensions())),
                ])
            );

            return;
        }

        $allowedExtensionsByType = self::allowedUploadExtensionsByType(
            is_numeric($this->document_type) ? (int) $this->document_type : null
        );

        if ([] !== $allowedExtensionsByType && !in_array($extension, $allowedExtensionsByType, true)) {
            $this->addError(
                $attribute,
                \Yii::t('common', 'Selected document type only allows: {types}.', [
                    'types' => strtoupper(implode(', ', $allowedExtensionsByType)),
                ])
            );
        }
    }

    public function getStorageFilePath(): ?string
    {
        if (empty($this->path)) {
            return null;
        }

        $relativePath = ltrim((string) $this->path, '/');
        $roots = [
            '@storage/web/source',
            '@storage/web/source/legacy_asset/671f6e6105723',
            '@storage/web',
        ];

        foreach ($roots as $root) {
            $directory = realpath(\Yii::getAlias($root));
            if ($directory === false) {
                continue;
            }
            $candidate = realpath($directory . DIRECTORY_SEPARATOR . $relativePath);
            if ($candidate !== false && str_starts_with($candidate, $directory . DIRECTORY_SEPARATOR)
                && is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    public function getUrl(): string
    {
        return $this->base_url.'/'.$this->path;
    }
}
