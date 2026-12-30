<?php

namespace project\console\controllers;

use Yii;
use yii\base\Exception;
use yii\base\InvalidConfigException;
use yii\base\InvalidRouteException;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\helpers\FileHelper;

class ProjectController extends Controller
{
    /** Prepare the application and apply required migrations on a fresh database.
     * @throws InvalidConfigException
     * @throws InvalidRouteException
     * @throws Exception
     */
    public function actionSetup(): int
    {
        $result = $this->confirmTarget('Prepare application files and apply project migrations');
        if ($result !== ExitCode::OK) {
            return $result;
        }

        [$app] = Yii::$app->createController('app');
        foreach ($app->writablePaths as $alias) {
            $path = Yii::getAlias($alias);
            if (!FileHelper::createDirectory($path, 0777)) {
                $this->stderr("Could not prepare $path.\n");
                return ExitCode::CANTCREAT;
            }
        }

        $app->runAction('set-writable');
        $app->runAction('set-executable');
        foreach ($app->writablePaths as $alias) {
            if (!is_writable(Yii::getAlias($alias))) {
                $this->stderr("Directory is not writable: $alias.\n");
                return ExitCode::CANTCREAT;
            }
        }
        foreach ($app->executablePaths as $alias) {
            if (!is_executable(Yii::getAlias($alias))) {
                $this->stderr("Entry point is not executable: $alias.\n");
                return ExitCode::CANTCREAT;
            }
        }

        $hasPlaceholders = false;
        foreach ($app->generateKeysPaths as $alias) {
            $content = @file_get_contents(Yii::getAlias($alias));
            if ($content === false) {
                $this->stderr("Could not read key configuration: $alias.\n");
                return ExitCode::IOERR;
            }
            $hasPlaceholders = $hasPlaceholders || str_contains($content, '<generated_key>');
        }
        if ($hasPlaceholders) {
            $app->runAction('set-keys');
            foreach ($app->generateKeysPaths as $alias) {
                $content = @file_get_contents(Yii::getAlias($alias));
                if ($content === false || str_contains($content, '<generated_key>')) {
                    $this->stderr("Could not initialize keys in $alias.\n");
                    return ExitCode::IOERR;
                }
            }
        }

        return $this->applyMigrations();
    }

    /** Apply required project migrations to the configured database. */
    public function actionMigrate(): int
    {
        $result = $this->confirmTarget('Apply project migrations');
        return $result === ExitCode::OK ? $this->applyMigrations() : $result;
    }

    private function confirmTarget(string $operation): int
    {
        $db = Yii::$app->db;
        if ($db->driverName !== 'mysql' || Yii::$app->authManager->db !== $db) {
            $this->stderr("Migration history and RBAC must share the configured MySQL connection.\n");
            return ExitCode::CONFIG;
        }
        $database = $db->createCommand('SELECT DATABASE()')->queryScalar();
        if (!is_string($database) || $database === '') {
            $this->stderr("Select a MySQL database in the application configuration.\n");
            return ExitCode::CONFIG;
        }

        return $this->confirm("$operation on [$database]?") ? ExitCode::OK : ExitCode::UNSPECIFIED_ERROR;
    }

    /**
     * @throws InvalidRouteException
     * @throws InvalidConfigException
     * @throws \yii\console\Exception
     */
    private function applyMigrations(): int
    {
        $config = require __DIR__ . '/../config/migration.php';
        [$migrate] = Yii::$app->createController('migrate');
        $migrate->migrationPath = $config['databasePaths'];
        $migrate->interactive = false;
        $result = $migrate->runAction('up');
        if ($result !== ExitCode::OK) {
            return $result ?? ExitCode::UNSPECIFIED_ERROR;
        }

        $result = Yii::$app->runAction('rbac-migrate/up', ['interactive' => false]);
        if ($result !== ExitCode::OK) {
            return $result ?? ExitCode::UNSPECIFIED_ERROR;
        }

        $auth = Yii::$app->authManager;
        foreach ($config['requiredRoles'] as $role) {
            if ($auth->getRole($role) === null) {
                $this->stderr("Required starter-kit role is missing: $role. Check the RBAC migration history.\n");
                return ExitCode::CONFIG;
            }
        }

        if ($config['projectRbacPath'] === null) {
            return ExitCode::OK;
        }

        $result = Yii::$app->runAction('rbac-migrate/up', [
            'migrationPath' => $config['projectRbacPath'],
            'interactive' => false,
        ]);

        return $result ?? ExitCode::UNSPECIFIED_ERROR;
    }
}
