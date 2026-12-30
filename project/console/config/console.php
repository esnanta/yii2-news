<?php

use project\console\controllers\ProjectController;
use project\modules\generator\controllers\GeneratorController;

$controllerMap = [
    'project' => ProjectController::class,
    'generator' => GeneratorController::class,
];

$dummyConfig = dirname(__DIR__, 3) . '/console/config/project-dummy.php';
if (is_file($dummyConfig)) {
    $controllerMap['project-dummy'] = require $dummyConfig;
}

return ['controllerMap' => $controllerMap];
