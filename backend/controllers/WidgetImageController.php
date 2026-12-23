<?php

namespace backend\controllers;

use backend\models\search\WidgetImageSearch;
use common\models\project\WidgetImage;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;

class WidgetImageController extends ProjectContentController
{
    protected const PERMISSION_PREFIX = '';
    protected const UPLOAD_FIELDS = ['image'];
    protected const UPLOAD_MODEL = WidgetImage::class;

    /** @inheritdoc */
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
        $widgetImage = new WidgetImage();

        if ($this->saveRecord($widgetImage)) {
            return $this->redirect(['index']);
        }

        $searchModel = new WidgetImageSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $widgetImage,
        ]);
    }

    /**
     * @param integer $id
     *
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $widgetImage = $this->findWidget($id);

        if ($this->saveRecord($widgetImage)) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $widgetImage,
        ]);
    }

    /**
     * @param integer $id
     *
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->deleteRecord($this->findWidget($id));

        return $this->redirect(['index']);
    }

    /**
     * @param integer $id
     *
     * @return WidgetImage
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findWidget($id)
    {
        if (($model = WidgetImage::findOne($id)) !== null) {
            $this->checkRecordAccess($model);
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}

