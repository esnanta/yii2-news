# Project Console Commands

## Overview

Run commands from the repository root using `php console/yii <route>`.
Ensure Composer dependencies are installed and `.env` is configured.
For isolated tests, use `php tests/bin/yii <route>` with a disposable test database.
See [Starter Kit console commands](../docs/console.md) for standard routes.

## Commands

| No | Route | Category | Purpose |
| ---: | --- | --- | --- |
| 1 | `project/setup` | Installation | Prepare runtime directories, permissions and keys; apply initial migrations. |
| 2 | `app/set-keys` | Maintenance | Replace key placeholders without changing existing keys. |
| 3 | `project/migrate` | Migration | Apply pending database, seed and RBAC migrations. |
| 4 | `project-dummy` | Dummy Data | Seed all optional sample datasets. |
| 5 | `project-dummy/author` | Dummy Data | Seed authors and social accounts. |
| 6 | `project-dummy/staff` | Dummy Data | Seed staff and social accounts; requires job titles. |
| 7 | `project-dummy/office-social-account` | Dummy Data | Seed social accounts for the default office. |
| 8 | `project-dummy/article` | Dummy Data | Seed articles, tags and pinned examples; requires authors and an active category. |
| 9 | `project-dummy/document` | Dummy Data | Seed PDF and JPEG documents; requires categories and writable storage. |
| 10 | `project-dummy/about` | Dummy Data | Seed sample About, Kami and Contact pages if their slugs are available. |
| 11 | `generator/base` | Code Generation | Check generator foundation files. |
| 12 | `generator/model-list` | Code Generation | List eligible database tables. |
| 13 | `generator/model TABLE` | Code Generation | Generate a model and query for one table. |
| 14 | `generator/model-group GROUP` | Code Generation | Generate models and queries by group. |
| 15 | `generator/model-all` | Code Generation | Generate all eligible models and queries. |
| 16 | `generator/search TABLE` | Code Generation | Generate a search model for one table. |
| 17 | `generator/search-group GROUP` | Code Generation | Generate search models by group. |
| 18 | `generator/search-all` | Code Generation | Generate all eligible search models. |
| 19 | `generator/crud TABLE` | Code Generation | Generate CRUD for a reviewed model. |
| 20 | `generator/crud-master` | Code Generation | Generate master CRUD for eligible tables. |
| 21 | `generator/crud-transaction` | Code Generation | Generate transaction CRUD for eligible tables. |

## Usage Notes

- **Installation and migration:** Use `project/setup` for a fresh database and
  `project:migrate` for an existing database. Back up the database and confirm
  the target before migration. Use `--interactive=0` only for a verified
  automation target. Database and seed migrations run before RBAC, using the
  prefixed `system_db_migration` and `system_rbac_migration` history tables.
  See [Migration Recovery](README.md#migration-recovery).
- **Dummy data:** Requires a prepared News database with `YII_ENV=dev` or
  `YII_ENV=test`. Use disposable database and storage. Existing records and
  files are preserved. Sample documents are stored in
  `storage/web/source/project-dummy/`.
- **Code generation:** Requires Composer development dependencies. Generate
  the `master` group before `transaction`, and review models before CRUD.
  Preview with `--dry-run` and optionally `--show-code`; writes require
  interactive confirmation. See the [generator guide](../console/modules/generator/README.md)
  and [configuration](../console/modules/generator/config/generator.php).
