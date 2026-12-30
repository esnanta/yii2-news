<?php

use project\console\controllers\DummyController;
use project\console\controllers\ProjectController;
use project\modules\generator\controllers\GeneratorController;

$controllerMap = [
    'project' => ProjectController::class,
    'generator' => GeneratorController::class,
];

if ((YII_ENV_DEV || YII_ENV_TEST) && class_exists(DummyController::class)) {
    $controllerMap['dummy'] = DummyController::class;
}

return ['controllerMap' => $controllerMap];
