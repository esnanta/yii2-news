<?php

use yii\db\Migration;
use yii\db\Query;
use yii\helpers\FileHelper;

class m261228_150000_seed_widget_image_storage extends Migration
{
    private const DEFAULT_IMAGES = [
        'logo_top' => 'logo.png',
        'logo_bottom' => 'logo.png',
        'hero_horizontal_top_center' => 'ads-1.jpg',
        'hero_horizontal_top_center_alt' => 'ads-2.jpg',
    ];

    public function safeUp()
    {
        $sourceDirectory = Yii::getAlias('@frontend/web/themes/bootstrap4news/assets/img');
        $targetDirectory = Yii::getAlias('@storage/web/source/widget-image');
        $storageBaseUrl = rtrim(Yii::getAlias('@storageUrl'), '/') . '/source';

        $rows = (new Query())
            ->from('{{%widget_image}}')
            ->where(['key' => array_keys(self::DEFAULT_IMAGES)])
            ->all($this->db);

        foreach ($rows as $row) {
            $filename = self::DEFAULT_IMAGES[$row['key']];
            $legacyBaseUrl = rtrim((string) $row['base_url'], '/');

            // Match the original seed, including installations moved from another host or base URL.
            if ($row['path'] !== $filename
                || !preg_match('~^https?://[^/]+(?:/[^?#]*)?/themes/bootstrap4news/assets/img$~i', $legacyBaseUrl)) {
                continue;
            }

            $source = $sourceDirectory . '/' . $filename;
            $target = $targetDirectory . '/' . $filename;

            if (!is_file($source) || !is_readable($source)) {
                throw new RuntimeException('Missing default widget image: ' . $source);
            }

            if (is_link($targetDirectory)
                || !FileHelper::createDirectory($targetDirectory, 0775)) {
                throw new RuntimeException('Cannot prepare widget image directory: ' . $targetDirectory);
            }

            if (is_link($target) || (file_exists($target) && !is_file($target))) {
                throw new RuntimeException('Unexpected widget image destination: ' . $target);
            }

            if (!is_file($target)) {
                // Exclusive creation prevents overwriting an existing file.
                $input = fopen($source, 'rb');
                if ($input === false) {
                    throw new RuntimeException('Cannot open default widget image: ' . $source);
                }

                try {
                    $output = fopen($target, 'xb');
                    if ($output === false) {
                        throw new RuntimeException('Cannot create widget image: ' . $target);
                    }

                    try {
                        $bytes = stream_copy_to_stream($input, $output);
                    } finally {
                        fclose($output);
                    }

                    if ($bytes === false || $bytes !== filesize($source)) {
                        unlink($target);
                        throw new RuntimeException('Cannot copy widget image: ' . $filename);
                    }
                } finally {
                    fclose($input);
                }
            }

            // Reuse identical files on retry; never replace a customized destination.
            $sourceHash = hash_file('sha256', $source);
            $targetHash = hash_file('sha256', $target);
            if ($sourceHash === false || $targetHash === false || $sourceHash !== $targetHash) {
                throw new RuntimeException('Existing widget image differs from default: ' . $target);
            }

            $this->update('{{%widget_image}}', [
                'base_url' => $storageBaseUrl,
                'path' => 'widget-image/' . $filename,
                'updated_at' => time(),
            ], [
                'id' => $row['id'],
                'key' => $row['key'],
                'base_url' => $row['base_url'],
                'path' => $row['path'],
            ]);
        }
    }

    public function safeDown()
    {
        echo "Cannot safely revert widget image URLs or remove shared storage files.\n";

        return false;
    }
}
