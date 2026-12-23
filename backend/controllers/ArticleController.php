<?php

namespace backend\controllers;

use backend\models\search\ArticleSearch;
use common\models\project\Article;
use common\service\DataListService;
use yii\base\ExitException;
use yii\db\Exception;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class ArticleController extends ProjectContentController
{
    protected const PERMISSION_PREFIX = 'article';
    protected const UPLOAD_FIELDS = ['thumbnail', 'attachments'];
    protected const UPLOAD_MODEL = Article::class;

    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ArticleSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        $dataProvider->sort->defaultOrder = ['is_pinned' => SORT_DESC, 'published_at' => SORT_DESC];

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'authorOptions' => DataListService::getAuthor(),
        ]);
    }

    /**
     * @return mixed
     */
    public function actionCreate()
    {
        $article = new Article();

        if ($this->saveRecord($article)) {
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $article,
            'authorOptions' => DataListService::getAuthor(),
            'categoryOptions' => DataListService::getArticleCategory(),
            'tagOptions' => DataListService::getTag(),
            'statusOptions' => Article::statuses(),
            'pinnedOptions' => Article::pinnedOptions(),
        ]);
    }

    /**
     * @return mixed
     *
     * @throws ExitException
     * @throws NotFoundHttpException
     * @throws Exception
     */
    public function actionUpdate(int $id)
    {
        $article = $this->findModel($id);

        if ($this->saveRecord($article)) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $article,
            'authorOptions' => DataListService::getAuthor(),
            'categoryOptions' => DataListService::getArticleCategory(),
            'tagOptions' => DataListService::getTag(),
            'statusOptions' => Article::statuses(),
            'pinnedOptions' => Article::pinnedOptions(),
        ]);
    }

    /**
     * @param int $id
     *
     * @return Response
     *
     * @throws NotFoundHttpException
     */
    public function actionDelete($id)
    {
        $this->deleteRecord($this->findModel($id));

        return $this->redirect(['index']);
    }

    /**
     * @return Article the loaded model
     *
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id): Article
    {
        if (($model = Article::findOne($id)) !== null) {
            $this->checkRecordAccess($model);
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
