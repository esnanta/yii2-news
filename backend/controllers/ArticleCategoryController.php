<?php

namespace backend\controllers;

use backend\models\search\ArticleCategorySearch;
use common\models\project\ArticleCategory;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;

class ArticleCategoryController extends ProjectContentController
{
    protected const PERMISSION_PREFIX = 'articleCategory';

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

    protected const INDEX_CREATES = true;

    public function actionIndex()
    {
        $category = new ArticleCategory();

        if ($this->saveRecord($category)) {
            return $this->redirect(['index']);
        }
        $searchModel = new ArticleCategorySearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        $categories = ArticleCategory::find()->noParents()->all();
        $categories = ArrayHelper::map($categories, 'id', 'title');

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $category,
            'categories' => $categories,
        ]);
    }

    /**
     * @param int $id
     *
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $category = $this->findModel($id);

        if ($this->saveRecord($category)) {
            return $this->redirect(['index']);
        }
        $categories = ArticleCategory::find()->noParents()->andWhere(['not', ['id' => $id]])->all();
        $categories = ArrayHelper::map($categories, 'id', 'title');

        return $this->render('update', [
            'model' => $category,
            'categories' => $categories,
        ]);
    }

    /**
     * @param int $id
     *
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->deleteRecord($this->findModel($id));

        return $this->redirect(['index']);
    }

    /**
     * @param int $id
     *
     * @return ArticleCategory the loaded model
     *
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ArticleCategory::findOne($id)) !== null) {
            $this->checkRecordAccess($model);
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
