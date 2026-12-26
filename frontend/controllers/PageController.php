<?php

namespace frontend\controllers;

use common\models\Page;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class PageController extends Controller
{
    public $layout = '/column1';

    public function actionView(string $slug): string
    {
        $model = Page::find()->published()->andWhere(['slug' => $slug])->one();
        if (!$model) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        $viewFile = 'view';
        if ($model->view && !str_starts_with($model->view, '_') && preg_match(Page::VIEW_PATTERN, $model->view)) {
            $candidate = $this->getViewPath() . '/' . $model->view . '.php';
            if (is_file($this->getView()->theme?->applyTo($candidate) ?? $candidate)) {
                $viewFile = $model->view;
            }
        }
        return $this->render($viewFile, ['model' => $model]);
    }
}
