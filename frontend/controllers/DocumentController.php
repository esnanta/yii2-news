<?php

namespace frontend\controllers;

use common\models\project\Document;
use common\models\project\DocumentCategory;
use frontend\models\search\DocumentSearch;
use Yii;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * DocumentController implements the actions for viewing and downloading Document models.
 */
class DocumentController extends Controller
{
    public $layout = '/column2_blog';

    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'index' => ['GET', 'HEAD'],
                    'view' => ['GET', 'HEAD'],
                    'download' => ['GET'],
                    'preview' => ['GET'],
                ],
            ],
        ];
    }

    /**
     * Handles the download of a document.
     * Increments the download counter and sends the file to the user.
     *
     * @throws NotFoundHttpException if the model or file cannot be found
     */
    public function actionDownload(int $id): Response
    {
        $model = $this->findModel($id);
        $response = $this->sendDocument($model, false);
        $model->updateCounters(['download_count' => 1]);
        return $response;
    }

    public function actionPreview(int $id): Response
    {
        return $this->sendDocument($this->findModel($id), true);
    }

    private function sendDocument(Document $model, bool $inline): Response
    {
        $path = (string) $model->path;
        if (preg_match('~(?:^|/)\.\.(?:/|$)|[\x00-\x1f]~', $path) || str_contains($path, chr(92))) {
            throw new NotFoundHttpException();
        }
        $file = $model->getStorageFilePath();
        if ($file === null || !is_readable($file)) {
            throw new NotFoundHttpException(Yii::t('frontend', 'The requested file does not exist.'));
        }

        $mimeType = FileHelper::getMimeType($file) ?: 'application/octet-stream';
        // Prevent active content from executing on the portal origin.
        if (in_array($mimeType, ['text/html', 'image/svg+xml', 'application/xhtml+xml', 'text/xml', 'application/xml'], true)) {
            $mimeType = 'application/octet-stream';
            $inline = false;
        }
        $response = Yii::$app->response;
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        return $response->sendFile($file, $model->name ?: basename($file), [
            'mimeType' => $mimeType,
            'inline' => $inline,
        ]);
    }

    /**
     * Lists publicly visible documents, newest entries first by default.
     */
    public function actionIndex(): string
    {
        $searchModel = new DocumentSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->getQueryParams());
        $dataProvider->getSort()->defaultOrder = ['id' => SORT_DESC];

        // Ensure only public documents are shown
        $dataProvider->query->andWhere(['is_visible' => Document::FLAG_YES])->with('category');

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'categoryOptions' => DocumentCategory::find()->select(['title', 'id'])
                ->where(['id' => Document::find()->select('category_id')->where(['is_visible' => Document::FLAG_YES])])
                ->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column(),
        ]);
    }

    /**
     * Displays a single Document model.
     * Increments the view counter.
     *
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView(int $id): string
    {
        $model = $this->findModel($id);
        $html = $this->render('view', ['model' => $model]);
        if (Yii::$app->request->isGet) {
            $model->updateCounters(['view_count' => 1]);
        }
        return $html;
    }

    /**
     * Finds the Document model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @return Document the loaded model
     *
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id): Document
    {
        if (($model = Document::findOne($id)) !== null) {
            $this->assertDocumentAccessible($model);
            return $model;
        }

        throw new NotFoundHttpException(\Yii::t('frontend', 'The requested page does not exist.'));
    }

    /**
     * Keeps private documents inaccessible for guests across view/preview/download endpoints.
     *
     * @throws NotFoundHttpException
     */
    protected function assertDocumentAccessible(Document $model): void
    {
        if (Document::FLAG_YES !== (int) $model->is_visible && \Yii::$app->user->isGuest) {
            throw new NotFoundHttpException(\Yii::t('frontend', 'The requested page does not exist.'));
        }
    }
}
