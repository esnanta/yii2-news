<?php

namespace backend\widgets;

use backend\controllers\ProjectContentController;
use common\base\BaseActiveRecord;
use common\widgets\ActionColumn;
use rmrevin\yii\fontawesome\FAS;
use Yii;
use yii\helpers\Html;

/** Use the existing grid buttons with the News permissions and submitted lock version. */
class ProjectActionColumn extends ActionColumn
{
    public function init()
    {
        $controller = Yii::$app->controller;
        if ($controller instanceof ProjectContentController) {
            foreach (['view', 'update', 'delete'] as $action) {
                $this->visibleButtons[$action] ??= static fn ($model): bool => $controller->canAction($action, $model);
            }
        }
        $this->buttons['delete'] ??= function ($url, $model): string {
            $title = Yii::t('yii', 'Delete');
            $options = [
                'title' => $title,
                'aria-label' => $title,
                'class' => ['btn', 'btn-danger', 'btn-xs'],
                'data' => [
                    'pjax' => '0',
                    'method' => 'post',
                    'confirm' => Yii::t('yii', 'Are you sure you want to delete this item?'),
                ],
            ];
            if ($model instanceof BaseActiveRecord) {
                $options['data']['params'] = ['verlock' => $model->verlock];
            }

            return Html::a(FAS::icon('trash', ['class' => ['fa-fw'], 'aria' => ['hidden' => true]]), $url,
                array_replace_recursive($options, $this->buttonOptions));
        };
        parent::init();
    }
}
