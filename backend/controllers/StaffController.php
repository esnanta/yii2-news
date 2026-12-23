<?php

namespace backend\controllers;

use backend\models\search\StaffSearch;
use common\models\project\Staff;
use common\service\DataListService;
use yii\db\Exception;
use yii\filters\VerbFilter;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * StaffController implements the CRUD actions for the Staff model.
 */
class StaffController extends ProjectContentController
{
    protected const PERMISSION_PREFIX = 'staff';
    protected const UPLOAD_FIELDS = ['image'];
    protected const UPLOAD_MODEL = Staff::class;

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
     * Lists all Staff models.
     *
     * @throws ForbiddenHttpException
     */
    public function actionIndex(): string
    {
        $searchModel = new StaffSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'officeOptions' => DataListService::getOffice(),
            'jobTitleOptions' => DataListService::getJobTitle(),
        ]);
    }

    /**
     * Displays a single Staff model.
     *
     * @param int $id ID
     *
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): string
    {
        $model = $this->findModel($id);
        $activeTab = (string) \Yii::$app->request->get('tab', 'profile');
        $socialAccounts = [];

        if ($activeTab === 'social-account') {
            $socialAccounts = $model->getStaffSocialAccounts()
                ->with('platform')
                ->orderBy(['sequence' => SORT_ASC, 'id' => SORT_ASC])
                ->all();
        }

        return $this->render('view', [
            'model' => $model,
            'activeTab' => $activeTab,
            'socialAccounts' => $socialAccounts,
            'officeOptions' => DataListService::getOffice(),
            'jobTitleOptions' => DataListService::getJobTitle(),
        ]);
    }

    /**
     * Creates a new Staff model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @throws ForbiddenHttpException
     * @throws Exception
     */
    public function actionCreate(): Response|string
    {
        $model = new Staff();

        if ($this->saveRecord($model)) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'officeOptions' => DataListService::getOffice(),
            'jobTitleOptions' => DataListService::getJobTitle(),
        ]);
    }

    /**
     * Updates an existing Staff model.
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
            'jobTitleOptions' => DataListService::getJobTitle(),
        ]);
    }

    /**
     * Deletes an existing Staff model.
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
     * Finds the Staff model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param int $id ID
     *
     * @return Staff the loaded model
     *
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id): Staff
    {
        if (($model = Staff::findOne($id)) !== null) {
            $this->checkRecordAccess($model);
            return $model;
        }

        throw new NotFoundHttpException(\Yii::t('app', 'The requested page does not exist.'));
    }
}
