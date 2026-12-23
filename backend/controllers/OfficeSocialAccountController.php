<?php

namespace backend\controllers;

use common\models\project\Office;
use common\models\project\OfficeSocialAccount;
use backend\models\search\OfficeSocialAccountSearch;
use common\service\DataListService;
use yii\db\Exception;
use yii\filters\VerbFilter;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * OfficeSocialAccountController implements the CRUD actions for the OfficeSocialAccount model.
 */
class OfficeSocialAccountController extends ProjectContentController
{
    protected const PERMISSION_PREFIX = 'officeSocialAccount';

    public function behaviors(): array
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
     * Lists all OfficeSocialAccount models.
     *
     * @throws ForbiddenHttpException
     */
    public function actionIndex(): string
    {
        $searchModel = new OfficeSocialAccountSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'officeOptions' => DataListService::getOffice(),
            'staffOptions' => DataListService::getStaff(),
            'socialPlatformOptions' => DataListService::getSocialPlatform(),
        ]);
    }

    /**
     * Displays a single OfficeSocialAccount model.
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
            'staffOptions' => DataListService::getStaff(),
            'socialPlatformOptions' => DataListService::getSocialPlatform(),
        ]);
    }

    /**
     * Creates a new OfficeSocialAccount model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @throws ForbiddenHttpException
     * @throws Exception
     */
    public function actionCreate(): Response|string
    {
        $model = new OfficeSocialAccount();
        $officeId = (int) \Yii::$app->request->get('office_id');
        $office = $officeId > 0 ? Office::findOne($officeId) : null;
        if ($office !== null) {
            $model->office_id = $office->id;
        }

        if ($this->saveRecord($model, $office !== null ? ['office_id' => $office->id] : [])) {
            if ($office !== null && $this->canAccess('office.view')) {
                return $this->redirect(['/office/view', 'id' => $model->office_id, 'tab' => 'social-account']);
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'officeOptions' => DataListService::getOffice(),
            'staffOptions' => DataListService::getStaff(),
            'socialPlatformOptions' => DataListService::getSocialPlatform(),
        ]);
    }

    /**
     * Updates an existing OfficeSocialAccount model.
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
        $officeId = (int) \Yii::$app->request->get('office_id');

        if ($this->saveRecord($model)) {
            if ($officeId > 0 && $model->office_id && $this->canAccess('office.view')) {
                return $this->redirect(['/office/view', 'id' => $model->office_id, 'tab' => 'social-account']);
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'officeOptions' => DataListService::getOffice(),
            'staffOptions' => DataListService::getStaff(),
            'socialPlatformOptions' => DataListService::getSocialPlatform(),
        ]);
    }

    /**
     * Deletes an existing OfficeSocialAccount model.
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
        $officeId = $model->office_id;
        $this->deleteRecord($model);

        if ((int) \Yii::$app->request->get('office_id') > 0) {
            return $this->redirect(['/office/view', 'id' => $officeId, 'tab' => 'social-account']);
        }

        return $this->redirect(['index']);
    }

    /**
     * Finds the OfficeSocialAccount model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param int $id ID
     *
     * @return OfficeSocialAccount the loaded model
     *
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id): OfficeSocialAccount
    {
        if (($model = OfficeSocialAccount::findOne($id)) !== null) {
            $this->checkRecordAccess($model);
            return $model;
        }

        throw new NotFoundHttpException(\Yii::t('app', 'The requested page does not exist.'));
    }
}
