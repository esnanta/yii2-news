<?php

use common\models\User;

return [
    'databasePaths' => [
        '@common/migrations/db',
        '@common/migrations/project/db',
        '@common/migrations/project/seed',
    ],
    'requiredRoles' => [User::ROLE_USER, User::ROLE_MANAGER, User::ROLE_ADMINISTRATOR],
    'projectRbacPath' => '@common/migrations/project/rbac',
];
