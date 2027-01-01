<?php

use common\base\BaseController;

$modelGroups = [
    'master' => [
        'office', 'employment', 'staff', 'course', 'document', 'educational_stage',
        'income', 'occupation', 'religion', 'residence', 'semester', 'transportation', 'digital_asset_category',
    ],
    'transaction' => [
        'admission_period', 'applicant', 'applicant_almamater', 'applicant_document',
        'applicant_family', 'applicant_grade', 'digital_asset',
    ],
];

return [
    'modelNamespace' => 'common\\models\\project',
    'searchNamespace' => 'backend\\models\\search',
    'controllerNamespace' => 'backend\\controllers',
    'viewRoot' => '@backend/views',
    'plainControllerClass' => BaseController::class,
    'persistenceContract' => require __DIR__ . '/project-persistence.php',
    'crudResources' => [],
    'includedTables' => array_merge(...array_values($modelGroups)),
    'excludedTables' => [
        'user', 'user_profile', 'user_token',
        'page', 'article', 'article_category', 'article_attachment', 'system_log',
        'counter', 'applicant_standing', 'dashblock', 'import_data', 'import_attribute', 'notification', 'site_link',
        'provinces', 'cities', 'districts', 'subdistricts', 'event', 'asset', 'asset_category',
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
