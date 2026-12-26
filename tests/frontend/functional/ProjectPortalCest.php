<?php

namespace tests\frontend;

use common\models\Page;
use common\models\project\Article;
use common\models\project\ArticleAttachment;
use common\models\project\ArticleCategory;
use common\models\project\Document;
use common\models\project\Author;
use common\models\project\Staff;
use PHPUnit\Framework\Assert;
use Yii;
use yii\helpers\FileHelper;

class ProjectPortalCest
{
    private ?string $file = null;

    public function _after(): void
    {
        if ($this->file !== null && is_file($this->file)) {
            unlink($this->file);
        }
        $this->file = null;
    }

    public function navigationFollowsPagePublicationStatus(FunctionalTester $I): void
    {
        $page = new Page([
            'title' => 'Portal navigation example',
            'slug' => uniqid('Portal-menu-'),
            'body' => 'Sample page content',
            'status' => Page::STATUS_DRAFT,
        ]);
        Assert::assertTrue($page->save(), json_encode($page->getErrors()));

        $I->amOnPage('/');
        $I->dontSee($page->title, '.navbar-nav');

        $page->status = Page::STATUS_PUBLISHED;
        Assert::assertTrue($page->save(), json_encode($page->getErrors()));
        $I->amOnPage('/');
        $I->seeLink($page->title, '/page/' . $page->slug);
        $I->amOnPage('/page/' . $page->slug);
        $I->seeResponseCodeIs(200);
        $I->see($page->title, '.navbar-nav .active');

        $page->status = Page::STATUS_DRAFT;
        Assert::assertTrue($page->save(), json_encode($page->getErrors()));
        $I->amOnPage('/');
        $I->dontSee($page->title, '.navbar-nav');
        $I->amOnPage('/page/' . $page->slug);
        $I->seeResponseCodeIs(404);
    }

    public function publishedArticlesUseTheThemeAndGuardAttachments(FunctionalTester $I): void
    {
        $path = $this->createFile();
        $category = new ArticleCategory(['title' => uniqid('Portal category '), 'status' => ArticleCategory::STATUS_ACTIVE]);
        Assert::assertTrue($category->save(), json_encode($category->getErrors()));

        $published = $this->createArticle($category, Article::STATUS_PUBLISHED, '-1 day');
        $draft = $this->createArticle($category, Article::STATUS_DRAFT, '-1 day');
        $future = $this->createArticle($category, Article::STATUS_PUBLISHED, '+1 day');
        $deleted = $this->createArticle($category, Article::STATUS_PUBLISHED, '-1 day');
        Assert::assertTrue($deleted->softDelete());

        $I->amOnPage('/article/index?cat=' . $category->id);
        $I->seeResponseCodeIs(200);
        $I->see($published->title);
        foreach ([$draft, $future, $deleted] as $restricted) {
            $I->dontSee($restricted->title);
        }

        $I->amOnPage('/article/' . $published->slug);
        $I->seeResponseCodeIs(200);
        $I->see($published->title, 'h1');
        Assert::assertSame(1, (int) Article::findOne($published->id)->view_count);

        foreach ([$published, $draft, $future, $deleted] as $article) {
            $attachment = new ArticleAttachment(['article_id' => $article->id, 'path' => $path, 'name' => 'portal.txt']);
            Assert::assertTrue($attachment->save(false));
            $I->amOnPage('/article/attachment-download?id=' . $attachment->id);
            $I->seeResponseCodeIs($article === $published ? 200 : 404);
        }

        $I->amOnPage('/article/attachment-download?id=0');
        $I->seeResponseCodeIs(404);
        $I->amOnPage('/sitemap.txt');
        $I->seeResponseCodeIs(200);
        $I->see('/article/' . $published->slug);
        $I->dontSee('/article/' . $future->slug);
    }

    public function documentGridAndDownloadsRespectVisibility(FunctionalTester $I): void
    {
        $path = $this->createFile();
        $public = $this->createDocument(Document::FLAG_YES, $path);
        $private = $this->createDocument(Document::FLAG_NO, $path);
        $missing = $this->createDocument(Document::FLAG_YES, $path . '.missing');
        $deleted = $this->createDocument(Document::FLAG_YES, $path);
        Assert::assertTrue($deleted->softDelete());
        $newest = $this->createDocument(Document::FLAG_YES, $path);

        $I->amOnRoute('/document/index', ['DocumentSearch' => ['title' => $public->title], 'sort' => 'title']);
        $I->seeResponseCodeIs(200);
        $I->seeLink($public->title);
        $I->seeElement('tr.filters input[name="DocumentSearch[title]"]');
        $I->seeElement('tr.filters select[name="DocumentSearch[category_id]"]');
        $I->seeElement('.document-index tbody .btn-group a[aria-label="View document"]');
        $I->seeElement('.document-index tbody .btn-group a[aria-label="Download document"]');
        $I->dontSee($private->title);
        $I->dontSee($missing->title);
        $I->amOnRoute('/document/index');
        $I->see($newest->title, '.document-index tbody tr:first-child');
        $I->dontSee($private->title);
        $I->dontSee($deleted->title);

        foreach (['view', 'preview', 'download'] as $action) {
            $I->amOnRoute('/document/' . $action, ['id' => $private->id]);
            $I->seeResponseCodeIs(404);
        }
        Assert::assertSame(0, (int) Document::findOne($private->id)->view_count);
        Assert::assertSame(0, (int) Document::findOne($private->id)->download_count);

        $I->amOnRoute('/document/view', ['id' => $public->id]);
        $I->seeResponseCodeIs(200);
        Assert::assertSame(1, (int) Document::findOne($public->id)->view_count);

        $I->amOnRoute('/document/preview', ['id' => $public->id]);
        $I->seeResponseCodeIs(200);
        Assert::assertSame(0, (int) Document::findOne($public->id)->download_count);

        $I->amOnRoute('/document/download', ['id' => $public->id]);
        $I->seeResponseCodeIs(200);
        Assert::assertSame(1, (int) Document::findOne($public->id)->download_count);

        $I->amOnRoute('/document/download', ['id' => $missing->id]);
        $I->seeResponseCodeIs(404);
        Assert::assertSame(0, (int) Document::findOne($missing->id)->download_count);

        $I->amLoggedInAs(2);
        $I->amOnRoute('/document/download', ['id' => $private->id]);
        $I->seeResponseCodeIs(200);
        Assert::assertSame(1, (int) Document::findOne($private->id)->download_count);
        $I->amOnRoute('/document/view', ['id' => $deleted->id]);
        $I->seeResponseCodeIs(404);
    }

    public function homeAndPublicProfilesUseCanonicalRoutes(FunctionalTester $I): void
    {
        $author = new Author(['title' => uniqid('Portal author ')]);
        Assert::assertTrue($author->save(false));
        $staffPrefix = uniqid('Portal staff ');
        $staff = new Staff([
            'title' => "$staffPrefix active",
            'initial' => 'PS',
            'status' => Staff::STATUS_ACTIVE,
        ]);
        $inactive = new Staff([
            'title' => "$staffPrefix inactive",
            'initial' => 'IS',
            'status' => Staff::STATUS_NOT_ACTIVE,
        ]);
        Assert::assertTrue($staff->save());
        Assert::assertTrue($inactive->save());

        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->seeElement('.brand');
        $I->amOnRoute('/author/view', ['id' => $author->id]);
        $I->seeResponseCodeIs(200);
        $I->see($author->title);
        $I->amOnRoute('/author/create');
        $I->seeResponseCodeIs(404);
        $I->amOnRoute('/staff/index', ['StaffSearch' => ['title' => $staffPrefix]]);
        $I->seeResponseCodeIs(200);
        $I->see($staff->title);
        $I->dontSee($inactive->title);
        $I->amOnRoute('/staff/view', ['id' => $inactive->id]);
        $I->seeResponseCodeIs(404);
        $I->amOnRoute('/user/sign-in/login');
        $I->seeResponseCodeIs(200);
        $I->seeElement('#login-form');
    }

    private function createArticle(ArticleCategory $category, int $status, string $publicationTime): Article
    {
        $title = uniqid('Portal article ');
        $article = new Article([
            'title' => $title,
            'body' => '<p>Portal article body</p>',
            'category_id' => $category->id,
            'published_at' => date('Y-m-d H:i:s', strtotime($publicationTime)),
            'status' => $status,
            'view_count' => 0,
        ]);
        Assert::assertTrue($article->save(), json_encode($article->getErrors()));
        Article::getDb()->createCommand()->update(Article::tableName(), ['view' => '@base/.env'], ['id' => $article->id])->execute();
        return $article;
    }

    private function createDocument(int $visibility, string $path): Document
    {
        $document = new Document([
            'title' => uniqid('Portal document '),
            'is_visible' => $visibility,
            'document_type' => Document::TYPE_PDF,
            'path' => $path,
            'name' => 'portal.txt',
            'size' => 20,
            'view_count' => 0,
            'download_count' => 0,
        ]);
        Assert::assertTrue($document->save(false));
        return $document;
    }

    private function createFile(): string
    {
        $directory = Yii::getAlias('@storage/web/source');
        FileHelper::createDirectory($directory);
        $path = uniqid('portal-') . '.txt';
        $this->file = $directory . '/' . $path;
        Assert::assertNotFalse(file_put_contents($this->file, 'Portal test content'));
        return $path;
    }
}
