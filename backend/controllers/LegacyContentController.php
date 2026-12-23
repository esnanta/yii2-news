<?php

namespace backend\controllers;

use Yii;
use yii\base\InlineAction;
use yii\web\Controller;
use yii\web\MethodNotAllowedHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/** Preserve legacy read links while keeping old module controllers away from News tables. */
final class LegacyContentController extends Controller
{
    public string $target = '';
    public array $readActions = ['index', 'view', 'create', 'update'];

    public function createAction($id)
    {
        $id = $id === '' ? 'index' : $id;
        return $this->target === '' ? null : new InlineAction($id, $this, 'actionForward');
    }

    public function actionForward(): Response
    {
        $request = Yii::$app->request;
        if (!$request->isGet && !$request->isHead) {
            Yii::$app->response->headers->set('Allow', 'GET, HEAD');
            throw new MethodNotAllowedHttpException('Open the record on the new route before submitting changes.');
        }
        if (!in_array($this->action->id, $this->readActions, true)) {
            throw new NotFoundHttpException();
        }

        $params = $request->getQueryParams();
        unset($params[Yii::$app->urlManager->routeParam]);
        return $this->redirect(array_merge(['/' . $this->target . '/' . $this->action->id], $params));
    }
}
