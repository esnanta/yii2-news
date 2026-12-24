<?php

namespace frontend\controllers;

use common\models\project\JobTitle;
use common\models\project\Office;
use common\models\project\Staff;
use common\models\project\StaffSocialAccount;
use frontend\models\search\StaffSearch;
use frontend\models\search\StaffSocialAccountSearch;
use yii\db\ActiveRecord;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Public staff directory and profiles.
 */
class StaffController extends Controller
{
    public $layout = '/column1';

    // Available: index-listview, index-gridview.
    public string $indexView = 'index-listview';

    public function behaviors(): array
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
     * Lists active staff.
     */
    public function actionIndex(): string
    {
        $searchModel = new StaffSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->getQueryParams());
        $dataProvider->query->andWhere(['status' => Staff::STATUS_ACTIVE])->with(['jobTitle', 'office']);
        $viewData = [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
        ];
        if ($this->indexView === 'index-gridview') {
            $viewData['jobTitles'] = JobTitle::find()->select(['title', 'id'])
                ->orderBy(['sequence' => SORT_ASC])->indexBy('id')->column();
            $viewData['offices'] = Office::find()->select(['title', 'id'])
                ->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column();
        }

        return $this->render($this->indexView, $viewData);
    }

    /**
     * Displays a single Staff model.
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): string
    {
        $model = $this->findModel($id);
        $searchModelMedia = new StaffSocialAccountSearch();
        $dataProviderSocial = $searchModelMedia->search(\Yii::$app->request->getQueryParams());
        $dataProviderSocial->query->andWhere([
            'is_visible' => StaffSocialAccount::FLAG_YES,
            'staff_id' => $model->id,
        ])->with('platform');

        return $this->render('view', [
            'model' => $model,
            'socialAccounts' => $dataProviderSocial->getModels(),
        ]);
    }


    /**
     * Finds the Staff model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param int $id
     *
     * @return array|ActiveRecord the loaded model
     *
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id): array|ActiveRecord
    {
        $model = Staff::find()->byId($id)->andWhere(['status' => Staff::STATUS_ACTIVE])
            ->with(['office', 'jobTitle'])->one();
        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
