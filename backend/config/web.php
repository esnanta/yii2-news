<?php
$contentRedirects = [];
$newsRoutes = [
    'article' => 'article',
    'category' => 'article-category',
    'author' => 'author',
    'author-social-account' => 'author-social-account',
    'document' => 'document',
    'document-category' => 'document-category',
    'job-title' => 'job-title',
    'office' => 'office',
    'office-social-account' => 'office-social-account',
    'social-platform' => 'social-platform',
    'staff' => 'staff',
    'staff-social-account' => 'staff-social-account',
];
foreach ($newsRoutes as $legacy => $target) {
    $readActions = in_array($legacy, ['article', 'category'], true)
        ? ['index', 'create', 'update']
        : ['index', 'view', 'create', 'update'];
    if ($legacy === 'document') {
        $readActions[] = 'download';
    }
    $contentRedirects[$legacy] = [
        'class' => backend\controllers\LegacyContentController::class,
        'target' => $target,
        'readActions' => $readActions,
    ];
}

$config = [
    'homeUrl' => Yii::getAlias('@backendUrl'),
    'controllerNamespace' => 'backend\controllers',
    'defaultRoute' => 'timeline-event/index',
    'components' => [
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'request' => [
            'cookieValidationKey' => env('BACKEND_COOKIE_VALIDATION_KEY'),
            'baseUrl' => env('BACKEND_BASE_URL'),
        ],
        'user' => [
            'class' => yii\web\User::class,
            'identityClass' => common\models\User::class,
            'loginUrl' => ['sign-in/login'],
            'enableAutoLogin' => true,
            'as afterLogin' => common\behaviors\LoginTimestampBehavior::class,
        ],
    ],
    'modules' => [
        'content' => [
            'class' => backend\modules\content\Module::class,
            'controllerMap' => $contentRedirects,
        ],
        'widget' => [
            'class' => backend\modules\widget\Module::class,
            'controllerMap' => [
                'image' => [
                    'class' => backend\controllers\LegacyContentController::class,
                    'target' => 'widget-image',
                    'readActions' => ['index', 'create', 'update'],
                ],
            ],
        ],
        'file' => [
            'class' => backend\modules\file\Module::class,
        ],
        'system' => [
            'class' => backend\modules\system\Module::class,
        ],
        'translation' => [
            'class' => backend\modules\translation\Module::class,
        ],
        'rbac' => [
            'class' => backend\modules\rbac\Module::class,
            'defaultRoute' => 'rbac-auth-item/index',
        ],
    ],
    'as globalAccess' => [
        'class' => common\behaviors\GlobalAccessBehavior::class,
        'rules' => [
            [
                'controllers' => ['sign-in'],
                'allow' => true,
                'roles' => ['?'],
                'actions' => ['login'],
            ],
            [
                'controllers' => ['sign-in'],
                'allow' => true,
                'roles' => ['@'],
                'actions' => ['logout'],
            ],
            [
                'controllers' => ['site'],
                'allow' => true,
                'roles' => ['?', '@'],
                'actions' => ['error'],
            ],
            [
                'controllers' => ['user'],
                'allow' => true,
                'roles' => ['administrator'],
            ],
            [
                'controllers' => ['user'],
                'allow' => false,
            ],
            [
                'controllers' => ['rbac/*'],
                'allow' => true,
                'roles' => ['administrator'],
            ],
            [
                'controllers' => ['rbac/*'],
                'allow' => false,
            ],
            [
                'allow' => true,
                'roles' => ['manager', 'administrator'],
            ],
        ],
    ],
];

if (YII_ENV_DEV) {
    $config['modules']['gii'] = [
        'class' => yii\gii\Module::class,
        'generators' => [
            'crud' => [
                'class' => yii\gii\generators\crud\Generator::class,
                'templates' => [
                    'yii2-starter-kit' => Yii::getAlias('@backend/views/_gii/templates'),
                ],
                'template' => 'yii2-starter-kit',
                'messageCategory' => 'backend',
            ],
        ],
    ];
}

return $config;
