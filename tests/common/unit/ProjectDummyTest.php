<?php

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\models\Page;
use common\models\User;
use common\models\project\Article;
use common\models\project\ArticleTag;
use common\models\project\Author;
use common\models\project\AuthorSocialAccount;
use common\models\project\Document;
use common\models\project\Office;
use common\models\project\OfficeSocialAccount;
use common\models\project\SocialPlatform;
use common\models\project\Staff;
use common\models\project\StaffSocialAccount;
use common\models\project\Tag;
use project\console\controllers\ProjectDummyController;
use Yii;
use yii\console\ExitCode;
use yii\db\Query;
use yii\db\Transaction;
use yii\helpers\FileHelper;
use yii\web\User as WebUser;

class ProjectDummyTest extends Unit
{
    private ?Transaction $transaction = null;
    private ?string $originalStorage = null;
    private ?string $temporaryStorage = null;

    protected function _before(): void
    {
        Yii::$app->set('user', [
            'class' => WebUser::class,
            'identityClass' => User::class,
            'enableSession' => false,
        ]);
        $this->originalStorage = Yii::getAlias('@storage');
        $this->temporaryStorage = sys_get_temp_dir() . '/yii2-news-dummy-' . bin2hex(random_bytes(8));
        FileHelper::createDirectory($this->temporaryStorage . '/web/source');
        Yii::setAlias('@storage', $this->temporaryStorage);
        $this->transaction = Yii::$app->db->beginTransaction();
    }

    protected function _after(): void
    {
        if ($this->transaction?->getIsActive()) {
            $this->transaction->rollBack();
        }
        if ($this->originalStorage !== null) {
            Yii::setAlias('@storage', $this->originalStorage);
        }
        if ($this->temporaryStorage !== null) {
            FileHelper::removeDirectory($this->temporaryStorage);
        }
    }

    public function testDefaultPersistsRelationsAndRerunPreservesRowsAndFiles(): void
    {
        $before = $this->snapshot();
        $about = Page::findOne(['slug' => 'about']);
        $this->assertNotNull($about, 'Run project/setup on the disposable test database first.');

        $this->assertSame(ExitCode::OK, $this->controller()->runAction(''));

        $after = $this->snapshot();
        foreach ([
            Author::class => 8, AuthorSocialAccount::class => 16,
            Staff::class => 12, StaffSocialAccount::class => 24,
            OfficeSocialAccount::class => 5, Article::class => 40, Document::class => 15,
        ] as $class => $count) {
            $this->assertCount(count($before[$class]) + $count, $after[$class], $class);
        }
        $articles = Article::find()->published()->andWhere(['like', 'slug', 'project-dummy-%', false])->all();
        $this->assertCount(40, $articles);
        $pinned = 0;
        foreach ($articles as $article) {
            $this->assertNotNull($article->author?->office);
            $this->assertStringEndsWith('@example.org', $article->author->email);
            $this->assertNotNull($article->category);
            $this->assertCount(2, $article->tags);
            $this->assertSame(0, (int) $article->verlock);
            $this->assertNotEmpty($article->uuid);
            $this->assertNotEmpty($article->created_at);
            $pinned += (int) $article->is_pinned === Article::FLAG_YES ? 1 : 0;
        }
        $this->assertSame(4, $pinned);

        $authors = Author::find()->where(['like', 'email', 'author.%@example.org', false])->all();
        $this->assertCount(8, $authors);
        foreach ($authors as $author) {
            $this->assertCount(2, $author->authorSocialAccounts);
            foreach ($author->authorSocialAccounts as $socialAccount) {
                $this->assertNotNull($socialAccount->platform);
                $this->assertStringStartsWith('https://example.org/', $socialAccount->profile_url);
            }
        }

        $staff = Staff::find()->where(['like', 'email', 'staff.%@example.org', false])->all();
        $this->assertCount(12, $staff);
        foreach ($staff as $person) {
            $this->assertSame(Staff::STATUS_ACTIVE, (int) $person->status);
            $this->assertNotNull($person->jobTitle);
            $this->assertCount(2, $person->staffSocialAccounts);
            $this->assertEqualsCanonicalizing(
                [StaffSocialAccount::FLAG_YES, StaffSocialAccount::FLAG_NO],
                array_map('intval', array_column($person->staffSocialAccounts, 'is_primary'))
            );
        }

        $files = [];
        $private = 0;
        $pdfs = 0;
        foreach (Document::find()->where(['like', 'path', 'project-dummy/%', false])->all() as $document) {
            $file = $document->getStorageFilePath();
            $this->assertNotNull($file);
            $this->assertFileIsReadable($file);
            $this->assertSame((int) $document->size, filesize($file));
            $this->assertSame($document->type, FileHelper::getMimeType($file, null, false));
            $this->assertNotNull($document->category);
            $this->assertSame(0, (int) $document->download_count);
            $private += (int) $document->is_visible === Document::FLAG_NO ? 1 : 0;
            $pdfs += (int) $document->document_type === Document::TYPE_PDF ? 1 : 0;
            $files[$file] = hash_file('sha256', $file);
        }
        $this->assertCount(15, $files);
        $this->assertSame(3, $private);
        $this->assertSame(10, $pdfs);
        $this->assertSame($about->attributes, Page::findOne($about->id)->attributes);
        $profile = Page::find()->published()->andWhere(['slug' => 'Kami'])->one();
        $this->assertNotNull($profile);
        $this->assertSame('Kami', $profile->slug);
        $this->assertSame('Tentang Kami', $profile->title);
        $this->assertSame(2, substr_count($profile->body, '<img '));
        $contact = Page::find()->published()->andWhere(['slug' => 'kontak'])->one();
        $this->assertNotNull($contact);
        $this->assertSame('Kontak Kami', $contact->title);

        $this->assertSame(ExitCode::OK, $this->controller()->runAction(''));
        $this->assertSame($after, $this->snapshot());
        foreach ($files as $file => $hash) {
            $this->assertSame($hash, hash_file('sha256', $file));
        }
    }

    public function testAboutActionInsertsIllustratedPageWhenSlugIsFree(): void
    {
        Page::deleteAll(['slug' => 'about']);

        $this->assertSame(ExitCode::OK, $this->controller()->runAction('about'));
        $page = Page::find()->published()->andWhere(['slug' => 'about'])->one();
        $this->assertNotNull($page);
        $this->assertSame('Tentang Kami', $page->title);
        $this->assertEmpty($page->view);
        $this->assertGreaterThan(0, (int) $page->created_at);
        $this->assertSame(3, substr_count($page->body, '<img '));
        $this->assertStringContainsString(rtrim(Yii::getAlias('@frontendUrl'), '/') . '/themes/bootstrap4news', $page->body);

        $this->assertSame(ExitCode::OK, $this->controller()->runAction('about'));
        $this->assertSame($page->attributes, Page::findOne($page->id)->attributes);
    }

    public function testPageSeedPreservesExistingDrafts(): void
    {
        $drafts = [];
        foreach (['Kami', 'kontak'] as $slug) {
            $page = new Page([
                'slug' => $slug,
                'title' => 'Draf yang sudah ada',
                'body' => 'Isi halaman yang sudah ada.',
                'status' => Page::STATUS_DRAFT,
            ]);
            $this->assertTrue($page->save());
            $drafts[] = Page::findOne($page->id);
        }

        $this->assertSame(ExitCode::OK, $this->controller()->runAction('about'));
        foreach ($drafts as $draft) {
            $this->assertSame($draft->attributes, Page::findOne($draft->id)->attributes);
        }
    }

    public function testConflictsPreserveUnrelatedOwnersAndDeletedOfficeAccount(): void
    {
        $office = Office::findOne(['unique_id' => 'moi']);
        $platform = SocialPlatform::findOne(['code' => 'facebook']);
        $this->assertNotNull($office);
        $this->assertNotNull($platform);

        $author = new Author(['title' => 'Existing author', 'email' => 'author.laras@example.org']);
        $this->assertTrue($author->save());
        $account = new OfficeSocialAccount([
            'office_id' => $office->id,
            'platform_id' => $platform->id,
            'profile_url' => 'https://example.org/existing',
        ]);
        $this->assertTrue($account->save());
        $this->assertTrue($account->softDelete());
        $before = OfficeSocialAccount::find()->withDeleted()->byId($account->id)->one()->attributes;

        $this->assertSame(ExitCode::OK, $this->controller()->runAction('author'));
        $this->assertFalse(AuthorSocialAccount::find()->withDeleted()->where(['author_id' => $author->id])->exists());
        $this->assertSame(1, (int) Author::find()->withDeleted()->where(['email' => $author->email])->count());
        $this->assertSame(ExitCode::OK, $this->controller()->runAction('office-social-account'));
        $this->assertSame($before, OfficeSocialAccount::find()->withDeleted()->byId($account->id)->one()->attributes);
        $this->assertSame(4, (int) OfficeSocialAccount::find()->where(['office_id' => $office->id])->count());
    }

    public function testArticleActionFailsWithoutDummyAuthors(): void
    {
        $before = $this->snapshot();
        $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $this->controller()->runAction('article'));
        $this->assertSame($before, $this->snapshot());
    }

    public function testFileConflictRollsBackAllDatasetsAndPreservesExistingFile(): void
    {
        $directory = $this->temporaryStorage . '/web/source/project-dummy';
        FileHelper::createDirectory($directory);
        $existing = $directory . '/jadwal-keliling.pdf';
        file_put_contents($existing, 'existing file');
        $before = $this->snapshot();

        $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $this->controller()->runAction(''));
        $this->assertSame($before, $this->snapshot());
        $this->assertSame([$existing], glob($directory . '/*'));
        $this->assertSame('existing file', file_get_contents($existing));
    }

    private function controller(): ProjectDummyController
    {
        return new ProjectDummyController('project-dummy', Yii::$app, ['interactive' => false]);
    }

    private function snapshot(): array
    {
        $snapshot = [];
        foreach ([
            Author::class, AuthorSocialAccount::class, Staff::class, StaffSocialAccount::class,
            OfficeSocialAccount::class, Article::class, Document::class, Page::class, Tag::class, ArticleTag::class,
        ] as $class) {
            $snapshot[$class] = (new Query())->from($class::tableName())
                ->orderBy(array_fill_keys($class::primaryKey(), SORT_ASC))->all();
        }

        return $snapshot;
    }
}
