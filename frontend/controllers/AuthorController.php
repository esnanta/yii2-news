<?php

namespace frontend\controllers;

use common\models\project\Article;
use common\models\project\ArticleCategory;
use common\models\project\Author;
use frontend\models\search\AuthorSearch;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * AuthorController implements the CRUD actions for Author model.
 */
class AuthorController extends Controller
{
    public $layout = '/column1';

    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'index' => ['GET', 'HEAD'],
                    'view' => ['GET', 'HEAD'],
                ],
            ],
        ];
    }

    /**
     * Lists all Author models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new AuthorSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());
        $dataProvider->query->with('authorSocialAccounts.platform');

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
        ]);
    }

    /**
     * Displays a single Author model.
     *
     * @param int        $id
     * @param null|mixed $title
     * @param null|mixed $cat
     *
     * @return mixed
     */
    public function actionView(int $id, ?string $title = null, ?int $cat = null): string
    {
        $model = Author::find()->with('authorSocialAccounts.platform')->byId($id)->one();
        if ($model === null) {
            throw new NotFoundHttpException();
        }

        $articles = Article::find()->published()->andWhere(['author_id' => $id]);
        $categoryCounts = (clone $articles)->select(['category_id', 'total' => new Expression('COUNT(*)')])
            ->andWhere(['not', ['category_id' => null]])->groupBy('category_id')
            ->indexBy('category_id')->asArray()->all();
        $categories = ArticleCategory::find()->active()->andWhere(['id' => array_keys($categoryCounts)])->all();
        $categoryTitle = Yii::t('frontend', 'All');
        if ($cat !== null && $cat > 0) {
            $category = ArticleCategory::find()->active()->byId($cat)->one();
            $categoryTitle = $category?->title ?? $categoryTitle;
            $articles->andWhere(['category_id' => $cat]);
        }

        return $this->render('view', [
            'model' => $model,
            'blogProvider' => new ActiveDataProvider([
                'query' => $articles,
                'sort' => ['defaultOrder' => ['created_at' => SORT_DESC]],
                'pagination' => ['pageSize' => 6],
            ]),
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
            'categoryTitle' => $categoryTitle,
        ]);
    }
}
