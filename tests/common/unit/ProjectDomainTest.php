<?php

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\filesystem\LocalFlysystemBuilder;
use common\models\project\Article;
use common\models\project\ArticleAttachment;
use common\models\project\ArticleCategory;
use common\models\project\ArticleTag;
use common\models\project\Document;
use common\models\project\Tag;
use common\models\project\WidgetImage;
use common\models\User;
use trntv\filekit\Storage;
use Yii;
use yii\caching\ArrayCache;
use yii\db\StaleObjectException;
use yii\db\Transaction;
use yii\helpers\FileHelper;

class ProjectDomainTest extends Unit
{
    private ?Transaction $transaction = null;

    protected function _before()
    {
        Yii::$app->set('user', [
            'class' => \yii\web\User::class,
            'identityClass' => User::class,
            'enableSession' => false,
        ]);
    }

    protected function _after()
    {
        if ($this->transaction?->getIsActive()) {
            $this->transaction->rollBack();
        }
    }

    public function testVersionedArticleWritesAndPublicationScopes(): void
    {
        $this->transaction = Article::getDb()->beginTransaction();
        $category = new ArticleCategory(['title' => uniqid('Stage 05 category '), 'status' => ArticleCategory::STATUS_ACTIVE]);
        $this->assertTrue($category->save(), json_encode($category->getErrors()));
        $article = $this->createArticle();
        $this->assertMatchesRegularExpression('/^[a-f0-9-]{36}$/D', $article->uuid);
        $this->assertNotEmpty($article->created_at);
        $this->assertNull($article->created_by);
        $this->assertArrayNotHasKey('verlock', array_flip($article->safeAttributes()));
        $this->assertArrayNotHasKey('uuid', array_flip($article->safeAttributes()));
        $this->assertArrayNotHasKey('created_at', array_flip($article->safeAttributes()));
        $stale = Article::findOne($article->id);

        $article->category_id = $category->id;
        $article->published_at = date('Y-m-d\TH:i', time() - 86400);
        $article->status = Article::STATUS_PUBLISHED;
        $this->assertTrue($article->saveWithExpectedVersion(0), json_encode($article->getErrors()));
        $this->assertSame($stale->uuid, $article->uuid);
        $this->assertNotEmpty($article->updated_at);
        $this->assertTrue(Article::find()->alias('a')->published()->andWhere(['a.id' => $article->id])->exists());
        $this->assertNotEmpty(Article::find()->alias('a')->getFullArchive()
            ->andWhere(['a.id' => $article->id])->asArray()->all());
        $usage = ArticleCategory::find()->alias('c')->getCategoriesUsage()
            ->andWhere(['c.id' => $category->id])->asArray()->one();
        $this->assertSame(1, (int) $usage['articlesCount']);

        $stale->tagTitles = [uniqid('Stage 05 stale tag ')];
        try {
            $stale->saveWithExpectedVersion(0);
            $this->fail('A stale related-only edit must fail.');
        } catch (StaleObjectException) {
            $this->assertFalse(Tag::find()->where(['title' => $stale->tagTitles])->exists());
        }

        $this->assertFalse($stale->softDelete());
        $this->assertTrue($article->softDelete());
        $this->assertFalse(Article::find()->alias('a')->published()->andWhere(['a.id' => $article->id])->exists());
        $this->assertTrue(Article::find()->deleted()->byId($article->id)->exists());
        $this->assertTrue($article->restore());
        $this->assertTrue(Article::find()->active()->byId($article->id)->exists());
    }

    public function testRelatedChangesRollbackAndExplicitEmptyInputClearsLinks(): void
    {
        $this->transaction = Article::getDb()->beginTransaction();
        $article = $this->createArticle();
        $tagTitle = uniqid('Stage 05 tag ');
        $article->setAttributes(['tagTitles' => [$tagTitle], 'attachments' => [['path' => 'stage05-fixture.pdf']]]);
        $this->assertTrue($article->saveWithExpectedVersion(0));
        $this->assertSame(1, (int) ArticleTag::find()->where(['article_id' => $article->id])->count());
        $attachment = ArticleAttachment::find()->where(['article_id' => $article->id])->one();
        $this->assertNotNull($attachment);

        $original = Article::findOne($article->id);
        $original->body = 'Unrelated edit';
        $this->assertTrue($original->saveWithExpectedVersion($article->verlock));
        $this->assertSame(1, (int) ArticleTag::find()->where(['article_id' => $article->id])->count());
        $this->assertTrue(ArticleAttachment::find()->byId($attachment->id)->exists());

        $failedTag = uniqid('Stage 05 rollback tag ');
        $original->setAttributes(['tagTitles' => [$failedTag], 'attachments' => [['path' => str_repeat('x', 256)]]]);
        try {
            $original->saveWithExpectedVersion($original->verlock);
            $this->fail('Invalid attachment should roll back the article and tags.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('Could not save an article attachment', $exception->getMessage());
        }
        $this->assertFalse(Tag::find()->where(['title' => $failedTag])->exists());
        $this->assertSame($tagTitle, Article::findOne($article->id)->tagTitles[0]);
        $this->assertTrue(ArticleAttachment::find()->byId($attachment->id)->exists());

        $original->setAttributes(['tagTitles' => [], 'attachments' => []]);
        $this->assertTrue($original->saveWithExpectedVersion($original->verlock));
        $this->assertFalse(ArticleTag::find()->where(['article_id' => $article->id])->exists());
        $this->assertTrue(ArticleAttachment::find()->deleted()->byId($attachment->id)->exists());
    }

    public function testDocumentValidationAndWidgetCacheInvalidation(): void
    {
        $document = new Document(['document_type' => Document::TYPE_PDF, 'documentFile' => ['name' => 'image.png']]);
        $document->validateDocumentFileType('documentFile');
        $this->assertTrue($document->hasErrors('documentFile'));
        $document->clearErrors();
        $document->documentFile = ['name' => 'description.pdf'];
        $document->validateDocumentFileType('documentFile');
        $this->assertFalse($document->hasErrors('documentFile'));

        $components = Yii::$app->getComponents();
        $original = $components['frontendCache'] ?? null;
        $cache = new ArrayCache();
        Yii::$app->set('frontendCache', $cache);
        try {
            $widget = new WidgetImage(['key' => 'stage05-widget']);
            $key = [WidgetImage::class, $widget->key];
            $cache->set($key, 'old');
            $widget->afterSave(true, []);
            $this->assertFalse($cache->get($key));
        } finally {
            Yii::$app->set('frontendCache', $original);
        }
    }

    public function testReplacingThumbnailKeepsPreviousFileWhenTransactionRollsBack(): void
    {
        $directory = sys_get_temp_dir() . '/yii2-news-upload-' . bin2hex(random_bytes(8));
        $originalStorage = Yii::$app->getComponents()['fileStorage'];
        try {
            Yii::$app->set('fileStorage', [
                'class' => Storage::class,
                'baseUrl' => 'https://example.test/storage',
                'filesystem' => ['class' => LocalFlysystemBuilder::class, 'path' => $directory],
            ]);
            $files = Yii::$app->fileStorage->getFilesystem();
            $files->write('original.png', 'original fixture');
            $files->write('replacement.png', 'replacement fixture');

            $this->transaction = Article::getDb()->beginTransaction();
            $article = $this->createArticle();
            $article->thumbnail = ['path' => 'original.png', 'base_url' => 'https://example.test/storage'];
            $this->assertTrue($article->saveWithExpectedVersion(0));
            $article = Article::findOne($article->id);
            $this->assertNotNull($article);
            $this->assertSame('original.png', $article->thumbnail['path']);

            $article->thumbnail = ['path' => 'replacement.png', 'base_url' => 'https://example.test/storage'];
            $this->assertTrue($article->saveWithExpectedVersion($article->verlock));
            $this->assertSame('replacement.png', $article->thumbnail_path);
            $this->assertTrue($files->fileExists('original.png'));
            $this->transaction->rollBack();

            $this->assertTrue($files->fileExists('original.png'));
            $this->assertTrue($files->fileExists('replacement.png'));
            $this->assertFalse(Article::find()->withDeleted()->byId($article->id)->exists());
        } finally {
            if ($this->transaction?->getIsActive()) {
                $this->transaction->rollBack();
            }
            Yii::$app->set('fileStorage', $originalStorage);
            FileHelper::removeDirectory($directory);
        }
    }

    private function createArticle(): Article
    {
        $article = new Article(['title' => uniqid('Stage 05 article '), 'body' => 'Fixture']);
        $this->assertTrue($article->save(), json_encode($article->getErrors()));
        return $article;
    }
}
