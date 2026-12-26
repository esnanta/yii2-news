<?php

namespace tests\backend\functional;

use common\models\project\Article;
use common\models\project\ArticleTag;
use common\models\project\Document;
use PHPUnit\Framework\Assert;
use tests\backend\FunctionalTester;
use Yii;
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
