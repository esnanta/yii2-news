# Project Console Commands

## Overview

Run commands from the repository root using `php console/yii <route>`.
Ensure Composer dependencies are installed and `.env` is configured.
For isolated tests, use `php tests/bin/yii <route>` with a disposable test database.
See [Starter Kit console commands](../docs/console.md) for standard routes.

## Standalone Configuration

| Command | Purpose |
| --- | --- |
| `php project/configure.php` | Install or update the console bootstrap and controller map hooks. |
| `php project/configure.php --dry-run` | Preview changes without writing files. |
| `php project/configure.php --check` | Verify the hooks and active generator foundation files without writing files. |

Run `taskctl -c project/taskctl.local.yaml run project:configure` and
`taskctl -c project/taskctl.local.yaml run project:check` for the equivalent
local tasks. Use `project/taskctl.hosting.yaml` for hosting.

The standalone CLI requires only PHP. The check reports missing foundation
files, which must be provisioned separately. Use the Yii routes below to verify
runtime compatibility. Controller and project configuration changes take effect
directly through the hooks.

## Yii Console Routes

| No | Route | Category | Purpose |
| ---: | --- | --- | --- |
| 1 | `project/setup` | Installation | Prepare runtime directories, permissions and keys; apply initial migrations. |
| 2 | `app/set-keys` | Maintenance | Replace key placeholders without changing existing keys. |
| 3 | `project/migrate` | Migration | Apply pending database, seed and RBAC migrations. |
| 4 | `dummy` | Dummy Data | Seed all optional sample datasets. |
| 5 | `dummy/author` | Dummy Data | Seed authors and social accounts. |
| 6 | `dummy/staff` | Dummy Data | Seed staff and social accounts; requires job titles. |
| 7 | `dummy/office-social-account` | Dummy Data | Seed social accounts for the default office. |
| 8 | `dummy/article` | Dummy Data | Seed articles, tags and pinned examples; requires authors and an active category. |
| 9 | `dummy/document` | Dummy Data | Seed PDF and JPEG documents; requires categories and writable storage. |
| 10 | `dummy/about` | Dummy Data | Seed sample About, Kami and Contact pages if their slugs are available. |
| 11 | `generator/base` | Code Generation | Check generator foundation files. |
| 12 | `generator/model-list` | Code Generation | List eligible database tables. |
| 13 | `generator/model TABLE` | Code Generation | Generate a model and query for one table. |
| 14 | `generator/model-group GROUP` | Code Generation | Generate models and queries by group. |
| 15 | `generator/model-all` | Code Generation | Generate all eligible models and queries. |
| 16 | `generator/search TABLE` | Code Generation | Generate a search model for one table. |
| 17 | `generator/search-group GROUP` | Code Generation | Generate search models by group. |
| 18 | `generator/search-all` | Code Generation | Generate all eligible search models. |
| 19 | `generator/crud TABLE` | Code Generation | Generate CRUD for a reviewed model. |
| 20 | `generator/crud-master` | Code Generation | Generate CRUD for the master group. |
| 21 | `generator/crud-transaction` | Code Generation | Generate CRUD for the transaction group. |

## Usage Notes

- **Installation and migration.** See [Installation and Deployment](README.md).
- **Dummy data.** The optional `DummyController` is registered as `dummy` only in dev/test. Remove or replace it when reusing the toolkit. Seeding requires a prepared disposable database in `dev` or `test` and checks domain prerequisites and confirms the target before writing.
- **Code generation.** Model and CRUD generation require Composer development dependencies, including Gii. The setup and migration routes also work with production dependencies. Generate `master` before `transaction`. See the [generator guide](modules/generator/README.md) and [configuration](modules/generator/config/generator.php).


## Migration Order

`project/setup` prepares runtime directories, permissions and key placeholders
before applying the same migration sequence as `project/migrate`.

1. Apply starter-kit database migrations, project database migrations, and required seed migrations using `{{%system_db_migration}}`.
2. Apply starter-kit RBAC migrations using `{{%system_rbac_migration}}`.
3. Verify the configured roles exist, then apply project RBAC migrations using the same RBAC history table.

Configure paths and roles in [migration.php](console/config/migration.php).
Optional dummy datasets use separate commands after migrations complete.
