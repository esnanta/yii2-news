<?php

namespace tests\backend\functional;

use common\components\filesystem\LocalFlysystemBuilder;
use common\models\FileStorageItem;
use common\models\project\Article;
use common\models\project\ArticleTag;
use common\models\project\Document;
use common\models\project\WidgetImage;
use PHPUnit\Framework\Assert;
use tests\backend\FunctionalTester;
use Yii;
use yii\helpers\FileHelper;
use yii\helpers\Url;

class ProjectContentCest
{
    private const ADMINISTRATOR = 1;
    private const MANAGER = 2;
    private const USER = 3;

    public function backendAdmissionAndProjectMenus(FunctionalTester $I): void
    {
        $I->amLoggedInAs(self::USER);
        $I->amOnRoute('/article/index');
        $I->seeResponseCodeIs(403);

        $I->amLoggedInAs(self::MANAGER);
        $I->amOnRoute('/article/index');
        $I->seeResponseCodeIs(200);
        $I->seeElement('a[href*="/article/index"]');
        $I->dontSeeElement('a[href*="/content/article/index"]');
        $I->dontSeeElement('a[href*="/content/category/index"]');
    }

    public function starterKitArticleAndCategoryRoutesAreDenied(FunctionalTester $I): void
    {
        foreach ([self::MANAGER, self::ADMINISTRATOR] as $user) {
            $I->amLoggedInAs($user);
            foreach (['/content/article/index', '/content/category/index'] as $route) {
                $I->amOnRoute($route);
                $I->seeResponseCodeIs(403);
            }
        }
    }

    public function legacyMutationIsBlockedAndStaleArticleCannotWriteTags(FunctionalTester $I): void
    {
        $I->amLoggedInAs(self::MANAGER);
        $article = new Article(['title' => uniqid('Stage 06 article '), 'body' => 'Initial body']);
        Assert::assertTrue($article->save(), json_encode($article->getErrors()));
        $version = (int) $article->verlock;

        $I->amOnRoute('/article/update', ['id' => $article->id]);
        $I->seeResponseCodeIs(200);
        $I->seeElement('input[name="verlock"][value="' . $version . '"]');
        $I->sendAjaxPostRequest(Url::to(['/content/article/delete', 'id' => $article->id]), [
            Yii::$app->request->csrfParam => Yii::$app->request->csrfToken,
            'verlock' => $version,
        ]);
        $I->seeResponseCodeIs(403);
        Assert::assertNotNull(Article::findOne($article->id));

        $article->body = 'A newer edit';
        Assert::assertTrue($article->saveWithExpectedVersion($version));
        $I->sendAjaxPostRequest(Url::to(['/article/update', 'id' => $article->id]), [
            Yii::$app->request->csrfParam => Yii::$app->request->csrfToken,
            'verlock' => $version,
            'Article' => ['tagTitles' => ['Stale tag']],
        ]);
        $I->seeResponseCodeIs(409);
        Assert::assertSame('A newer edit', Article::findOne($article->id)->body);
        Assert::assertFalse(ArticleTag::find()->where(['article_id' => $article->id])->exists());
    }

    public function existingPageAndImageWidgetRemainAccessible(FunctionalTester $I): void
    {
        $I->amLoggedInAs(self::ADMINISTRATOR);
        $I->amOnRoute('/content/page/create');
        $I->seeResponseCodeIs(200);
        $I->seeElement('input[name="Page[title]"]');

        $I->amOnRoute('/widget/image/index');
        $I->seeResponseCodeIs(404);

        $I->amOnRoute('/widget-image/index');
        $I->seeResponseCodeIs(200);
        $I->seeElement('input[name="WidgetImage[key]"]');
        $I->dontSeeElement('input[name="verlock"]');
    }

    public function uploadedThumbnailIsStoredAndCanBeSavedWithAnArticle(FunctionalTester $I): void
    {
        $I->amLoggedInAs(self::MANAGER);
        $I->amOnRoute('/article/create');
        $I->seeResponseCodeIs(200);
        $fileParam = $I->grabAttributeFrom('input[name="Article[thumbnail]"] + input[type="file"]', 'name');
        Assert::assertNotEmpty($fileParam);
        Assert::assertTrue(Yii::$app->db->dsn === env('TEST_DB_DSN'), 'Expected the test DSN.');
        Assert::assertTrue(Yii::$app->db->dsn !== env('DB_DSN'), 'Expected a separate test DSN.');

        $directory = sys_get_temp_dir() . '/yii2-news-upload-' . bin2hex(random_bytes(8));
        $originalStorage = Yii::$app->getComponents()['fileStorage'];
        $storage = require Yii::getAlias('@common/config/base.php');
        $storage = $storage['components']['fileStorage'];
        $storage['baseUrl'] = 'https://example.test/storage';
        $storage['filesystem'] = ['class' => LocalFlysystemBuilder::class, 'path' => $directory];

        try {
            Yii::$app->set('fileStorage', $storage);
            $image = imagecreatetruecolor(1, 1);
            ob_start();
            imagepng($image);
            $content = (string) ob_get_clean();
            $upload = $I->makeUploadFile('thumbnail.png', $content, 'image/png');
            $I->sendMultipartPost(
                Url::to(['/article/upload-image', 'fileparam' => $fileParam]),
                [],
                [$fileParam => $upload]
            );
            $I->seeResponseCodeIs(200);
            $response = json_decode($I->grabPageSource(), true, 512, JSON_THROW_ON_ERROR);
            $thumbnail = $response['files'][0] ?? [];
            Assert::assertNotEmpty($thumbnail['path'] ?? null, json_encode($response));

            $record = FileStorageItem::findOne(['component' => 'fileStorage', 'path' => $thumbnail['path']]);
            Assert::assertNotNull($record);
            Assert::assertSame('image/png', $record->type);
            Assert::assertSame(strlen($content), (int) $record->size);
            Assert::assertSame($content, Yii::$app->fileStorage->getFilesystem()->read($record->path));

            $title = 'Upload fixture ' . bin2hex(random_bytes(8));
            $I->sendMultipartPost(Url::to(['/article/create']), [
                'Article' => [
                    'title' => $title,
                    'body' => 'Fixture',
                    'thumbnail' => [
                        'path' => $thumbnail['path'],
                        'name' => $thumbnail['name'],
                        'base_url' => 'https://example.test/submitted',
                    ],
                ],
            ], []);
            $article = Article::findOne(['title' => $title]);
            Assert::assertNotNull($article, 'The article was not saved after uploading the thumbnail.');
            Assert::assertSame($record->path, $article->thumbnail_path);
            Assert::assertSame($storage['baseUrl'], $article->thumbnail_base_url);
        } finally {
            Yii::$app->set('fileStorage', $originalStorage);
            FileHelper::removeDirectory($directory);
        }
    }

    public function uploadedWidgetImageIsPublicAndCanBeSaved(FunctionalTester $I): void
    {
        $I->amLoggedInAs(self::ADMINISTRATOR);
        $I->amOnRoute('/widget-image/index');
        $I->seeResponseCodeIs(200);
        $fileParam = $I->grabAttributeFrom('input[name="WidgetImage[image]"] + input[type="file"]', 'name');
        Assert::assertNotEmpty($fileParam);
        Assert::assertSame(env('TEST_DB_DSN'), Yii::$app->db->dsn, 'Expected the test DSN.');
        Assert::assertNotSame(env('DB_DSN'), Yii::$app->db->dsn, 'Expected a separate test DSN.');

        $directory = sys_get_temp_dir() . '/yii2-news-upload-' . bin2hex(random_bytes(8));
        $definitions = Yii::$app->getComponents();
        $originalStorage = Yii::$app->getComponents(false)['fileStorage'] ?? $definitions['fileStorage'];
        $storage = $definitions['fileStorage'];
        $storage['baseUrl'] = 'https://example.test/storage/source';
        $storage['filesystem'] = ['class' => LocalFlysystemBuilder::class, 'path' => $directory];
        $posix = DIRECTORY_SEPARATOR === '/';
        $umask = $posix ? umask(0002) : null;
        try {
            // Simulate provisioned parents while leaving FileKit to create the numbered directory.
            FileHelper::createDirectory($directory . '/project/widget-image', 0755);
            Yii::$app->set('fileStorage', $storage);
            $image = imagecreatetruecolor(1, 1);
            ob_start();
            imagepng($image);
            $content = (string) ob_get_clean();
            $upload = $I->makeUploadFile('widget-image.png', $content, 'image/png');
            $I->sendMultipartPost(
                Url::to(['/widget-image/upload-image', 'fileparam' => $fileParam]),
                [],
                [$fileParam => $upload]
            );
            $I->seeResponseCodeIs(200);
            $response = json_decode($I->grabPageSource(), true, 512, JSON_THROW_ON_ERROR);
            $preview = $response['files'][0] ?? [];
            $path = $preview['path'] ?? '';
            Assert::assertMatchesRegularExpression('~^project/widget-image/1/[^/]+\.png$~', $path, json_encode($response));
            Assert::assertSame($storage['baseUrl'], $preview['base_url']);
            Assert::assertSame($storage['baseUrl'] . '/' . $path, $preview['url']);

            $record = FileStorageItem::findOne(['component' => 'fileStorage', 'path' => $path]);
            Assert::assertNotNull($record);
            Assert::assertSame('image/png', $record->type);
            Assert::assertSame(strlen($content), (int) $record->size);
            Assert::assertSame($content, file_get_contents($directory . '/' . $path));
            if ($posix) {
                Assert::assertSame(0755, fileperms($directory . '/' . dirname($path)) & 0777);
                Assert::assertSame(0644, fileperms($directory . '/' . $path) & 0777);
            }

            $key = 'upload-fixture-' . bin2hex(random_bytes(8));
            $I->sendMultipartPost(Url::to(['/widget-image/index']), [
                'WidgetImage' => [
                    'key' => $key,
                    'title' => 'Upload fixture',
                    'image' => [
                        'path' => $path,
                        'name' => $preview['name'],
                        'base_url' => 'https://example.test/submitted',
                    ],
                ],
            ], []);
            $widget = WidgetImage::findOne(['key' => $key]);
            Assert::assertNotNull($widget, 'The widget was not saved after uploading the image.');
            Assert::assertSame($record->path, $widget->path);
            Assert::assertSame($storage['baseUrl'], $widget->base_url);
            Assert::assertSame($record->type, $widget->mime_type);
            Assert::assertSame((int) $record->size, (int) $widget->size);
            Assert::assertSame($content, file_get_contents($directory . '/' . $widget->path));
            Assert::assertTrue(FileStorageItem::find()->where(['id' => $record->id])->exists());
        } finally {
            if ($umask !== null) {
                umask($umask);
            }
            Yii::$app->set('fileStorage', $originalStorage);
            FileHelper::removeDirectory($directory);
        }
    }

    public function rejectsUntrackedUploadAndKeepsMissingFileCounterUnchanged(FunctionalTester $I): void
    {
        $I->amLoggedInAs(self::MANAGER);
        $I->amOnRoute('/article/create');
        $I->seeResponseCodeIs(200);
        $title = uniqid('Stage 06 upload ');
        $I->sendAjaxPostRequest(Url::to(['/article/create']), [
            Yii::$app->request->csrfParam => Yii::$app->request->csrfToken,
            'Article' => [
                'title' => $title,
                'body' => 'Fixture',
                'thumbnail' => ['path' => 'project/article/untracked.png'],
            ],
        ]);
        $I->seeResponseCodeIs(400);
        Assert::assertFalse(Article::find()->where(['title' => $title])->exists());

        $document = new Document([
            'title' => 'Missing download fixture',
            'document_type' => Document::TYPE_PDF,
            'path' => uniqid('stage06-missing-') . '.pdf',
            'download_count' => 0,
        ]);
        Assert::assertTrue($document->save(), json_encode($document->getErrors()));
        $I->amOnRoute('/document/download', ['id' => $document->id]);
        $I->seeResponseCodeIs(404);
        Assert::assertSame(0, (int) Document::findOne($document->id)->download_count);
    }
}
