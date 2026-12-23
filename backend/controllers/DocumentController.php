<?php

namespace backend\controllers;

use common\models\project\Document;
use backend\models\search\DocumentSearch;
use common\service\DataListService;
use yii\db\Exception;
use yii\filters\VerbFilter;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * DocumentController implements the CRUD actions for the Document model.
 */
class DocumentController extends ProjectContentController
{
    protected const PERMISSION_PREFIX = 'document';
    protected const UPLOAD_FIELDS = ['documentFile'];
    protected const UPLOAD_MODEL = Document::class;

    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                    'download' => ['get'],
                ],
            ],
        ];
    }

    /**
     * Lists all Document models.
     *
     * @throws ForbiddenHttpException
     */
    public function actionIndex(): string
    {
        $searchModel = new DocumentSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'officeOptions' => DataListService::getOffice(),
            'documentCategoryOptions' => DataListService::getDocumentCategory(),
            'visibleOptions' => Document::visibleOptions(),
            'documentTypeOptions' => Document::documentTypeOptions(),
        ]);
    }

    /**
     * Displays a single Document model.
     *
     * @param int $id ID
     *
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): string
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
            'officeOptions' => DataListService::getOffice(),
            'documentCategoryOptions' => DataListService::getDocumentCategory(),
            'visibleOptions' => Document::visibleOptions(),
            'documentTypeOptions' => Document::documentTypeOptions(),
        ]);
    }

    /**
     * Downloads document file from storage.
     *
     * @param int $id ID
     *
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionDownload(int $id): Response
    {
        $model = $this->findModel($id);
        $filePath = $model->getStorageFilePath();
        if ($filePath === null || !is_readable($filePath)) {
            throw new NotFoundHttpException(\Yii::t('backend', 'Document file was not found.'));
        }

        $options = ['inline' => false];
        if (!empty($model->type)) {
            $options['mimeType'] = $model->type;
        }

        $response = \Yii::$app->response->sendFile(
            $filePath,
            !empty($model->name) ? $model->name : basename($filePath),
            $options
        );
        if (!$model->updateCounters(['download_count' => 1])) {
            throw new NotFoundHttpException(\Yii::t('backend', 'Document file was not found.'));
        }
        return $response;
    }

    /**
     * Creates a new Document model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @throws ForbiddenHttpException
     * @throws Exception
     */
    public function actionCreate(): Response|string
    {
        $model = new Document();

        if ($this->saveRecord($model)) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'officeOptions' => DataListService::getOffice(),
            'documentCategoryOptions' => DataListService::getDocumentCategory(),
        ]);
    }

    /**
     * Updates an existing Document model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param int $id ID
     *
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     * @throws Exception
     */
    public function actionUpdate(int $id): Response|string
    {
        $model = $this->findModel($id);

        if ($this->saveRecord($model)) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'officeOptions' => DataListService::getOffice(),
            'documentCategoryOptions' => DataListService::getDocumentCategory(),
        ]);
    }

    /**
     * Deletes an existing Document model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param int $id ID
     *
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);
        $this->deleteRecord($model);

        return $this->redirect(['index']);
    }

    /**
     * Finds the Document model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param int $id ID
     *
     * @return Document the loaded model
     *
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id): Document
    {
        if (($model = Document::findOne($id)) !== null) {
            $this->checkRecordAccess($model);
            return $model;
        }

        throw new NotFoundHttpException(\Yii::t('app', 'The requested page does not exist.'));
    }
}
