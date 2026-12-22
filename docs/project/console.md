# Project Console Commands

Run these commands from the repository root with Composer dependencies installed and the local environment configured. The console uses the MySQL connection and table prefix configured in `.env`. Check the selected database and take a backup before upgrading an existing installation.

| Route | Purpose |
| --- | --- |
| `php console/yii project/setup` | Prepare runtime directories and entry points, replace key placeholders, and apply pending migrations for a fresh News installation. |
| `php console/yii project/migrate` | Apply pending database, seed, and RBAC migrations for an existing News installation. |

Setup and upgrade show the selected database at the interactive confirmation. For an explicitly configured automation target, pass `--interactive=0`. A canceled confirmation or failed step returns a nonzero exit code. Database and seed migrations run before RBAC. The commands reuse the existing prefixed `system_db_migration` and `system_rbac_migration` history tables.

For isolated tests, use `php tests/bin/yii project/setup --interactive=0` after checking that the configured test database is disposable. The test entry point selects the configured test connection.

The existing Makefile and taskctl setup entry points call starter-kit `app/setup`. Run `project/setup` directly for a complete News installation, including on hosting. The project routes exclude dummy data. Avoid starter-kit `app/demo-data` on a News database until compatible News models are available. For recovery after a failed upgrade, follow the [project migration guide](migrations.md).
