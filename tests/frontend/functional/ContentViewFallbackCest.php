<?php

namespace tests\frontend;

use common\models\project\Article;
use PHPUnit\Framework\Assert;
use Yii;

/**
 * Checks that a stored invalid `view` value falls back to the default template.
 */
class ContentViewFallbackCest
{
    private const ARTICLE_SLUG = 'view-fallback-article';
    private const PAGE_SLUG = 'view-fallback-page';
    private const ARTICLE_NEWLINE_SLUG = 'view-fallback-article-newline';
    private const PAGE_NEWLINE_SLUG = 'view-fallback-page-newline';

    public function _before(FunctionalTester $I)
    {
        $this->deleteRows();

        $now = time();
        $this->createArticle(self::ARTICLE_SLUG, 'Fallback Article Title', '@base/.env');
        Yii::$app->db->createCommand()->insert('{{%page}}', [
            'slug' => self::PAGE_SLUG,
            'title' => 'Fallback Page Title',
            'body' => 'Fallback page body',
            'view' => '@base/.env',
            'status' => 1,
            'created_at' => $now - 10,
            'updated_at' => $now - 10,
        ])->execute();

        $this->createArticle(self::ARTICLE_NEWLINE_SLUG, 'Fallback Newline Article Title', "view\n");
        Yii::$app->db->createCommand()->insert('{{%page}}', [
            'slug' => self::PAGE_NEWLINE_SLUG,
            'title' => 'Fallback Newline Page Title',
            'body' => 'Fallback page body',
            'view' => "view\n",
            'status' => 1,
            'created_at' => $now - 10,
            'updated_at' => $now - 10,
        ])->execute();
    }

    private function createArticle(string $slug, string $title, string $view): void
    {
        $article = new Article([
            'slug' => $slug,
            'title' => $title,
            'body' => 'Fallback article body',
            'status' => Article::STATUS_PUBLISHED,
            'published_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
        ]);
        Assert::assertTrue($article->save(false));
        Yii::$app->db->createCommand()->update(Article::tableName(), ['view' => $view], ['id' => $article->id])->execute();
    }

    public function _after(FunctionalTester $I)
    {
        $this->deleteRows();
    }

    protected function deleteRows()
    {
        Yii::$app->db->createCommand()->delete('{{%article}}', ['slug' => self::ARTICLE_SLUG])->execute();
        Yii::$app->db->createCommand()->delete('{{%page}}', ['slug' => self::PAGE_SLUG])->execute();
        Yii::$app->db->createCommand()->delete('{{%article}}', ['slug' => self::ARTICLE_NEWLINE_SLUG])->execute();
        Yii::$app->db->createCommand()->delete('{{%page}}', ['slug' => self::PAGE_NEWLINE_SLUG])->execute();
    }

    public function testArticleFallsBackToDefaultView(FunctionalTester $I)
    {
        $I->amOnPage('/article/' . self::ARTICLE_SLUG);
        $I->seeResponseCodeIs(200);
        $I->see('Fallback Article Title', 'h1');
        $I->dontSee('DB_PASSWORD');
        $I->dontSee('COOKIE_VALIDATION_KEY');
    }

    public function testPageFallsBackToDefaultView(FunctionalTester $I)
    {
        $I->amOnPage('/page/' . self::PAGE_SLUG);
        $I->seeResponseCodeIs(200);
        $I->see('Fallback Page Title', 'h1');
        $I->dontSee('DB_PASSWORD');
        $I->dontSee('COOKIE_VALIDATION_KEY');
    }

    public function testArticleWithTrailingNewlineFallsBackToDefaultView(FunctionalTester $I)
    {
        $I->amOnPage('/article/' . self::ARTICLE_NEWLINE_SLUG);
        $I->seeResponseCodeIs(200);
        $I->see('Fallback Newline Article Title', 'h1');
        $I->dontSee('DB_PASSWORD');
        $I->dontSee('COOKIE_VALIDATION_KEY');
    }

    public function testPageWithTrailingNewlineFallsBackToDefaultView(FunctionalTester $I)
    {
        $I->amOnPage('/page/' . self::PAGE_NEWLINE_SLUG);
        $I->seeResponseCodeIs(200);
        $I->see('Fallback Newline Page Title', 'h1');
        $I->dontSee('DB_PASSWORD');
        $I->dontSee('COOKIE_VALIDATION_KEY');
    }
}
