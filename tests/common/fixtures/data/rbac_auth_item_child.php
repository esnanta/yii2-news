<?php

return [
    [
        'parent' => 'user',
        'child' => 'editOwnModel',
    ],
    [
        'parent' => 'manager',
        'child' => 'loginToBackend',
    ],
    [
        'parent' => 'administrator',
        'child' => 'manager',
    ],
    [
        'parent' => 'manager',
        'child' => 'user',
    ],
    // Project permissions exercised by ProjectContentCest.
    [
        'parent' => 'user',
        'child' => 'article.index',
    ],
    [
        'parent' => 'manager',
        'child' => 'article.create',
    ],
    [
        'parent' => 'manager',
        'child' => 'article.update',
    ],
    [
        'parent' => 'user',
        'child' => 'document.view',
    ],
];
