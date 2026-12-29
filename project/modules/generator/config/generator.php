<?php

use common\base\BaseController;

$modelGroups = [
    'master' => [
        'article_category', 'tag', 'author', 'author_social_account',
        'office', 'office_social_account', 'staff', 'staff_social_account', 'job_title', 'social_platform',
        'document_category', 'widget_image',
    ],
    'transaction' => ['article', 'article_attachment', 'article_tag', 'document'],
];

return [
    'modelNamespace' => 'common\\models\\project',
    'searchNamespace' => 'backend\\models\\search',
    'controllerNamespace' => 'backend\\controllers',
    'viewRoot' => '@backend/views',
    'plainControllerClass' => BaseController::class,
    'persistenceContract' => require __DIR__ . '/project-persistance.php',
    'crudResources' => [],
    'includedTables' => array_merge(...array_values($modelGroups)),
    'excludedTables' => [
        'user', 'user_profile', 'user_token',
        'page',
        'file_storage_item', 'key_storage_item', 'timeline_event', 'i18n_message', 'i18n_source_message',
        'widget_menu', 'widget_text', 'widget_carousel', 'widget_carousel_item',
        'migration', 'session', 'cache', 'queue',
        'rbac_auth_item', 'rbac_auth_item_child', 'rbac_auth_assignment', 'rbac_auth_rule',
        'system_db_migration', 'system_rbac_migration', 'system_project_migration',
        'system_project_rbac_migration', 'system_project_dummy_migration',
    ],
    'modelGroups' => $modelGroups,
    'internalColumns' => [
        'created_at', 'created_by', 'updated_at', 'updated_by',
        'is_deleted', 'deleted_at', 'deleted_by', 'verlock', 'uuid',
    ],
    'relationModelMap' => ['User' => \common\models\User::class],
    'stringPrimaryKeys' => [],
    'crudNameAttributes' => ['title'],
    'crudReferences' => [],
    'crudFormClass' => 'crud-form',
    'searchTimeZone' => 'Asia/Jakarta',
];
