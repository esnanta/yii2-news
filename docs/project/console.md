# Project Console Commands

Run these commands from the repository root with Composer dependencies installed and the local environment configured. The console uses the MySQL connection and table prefix configured in `.env`. Check the selected database and take a backup before upgrading an existing installation.

| Route | Purpose |
| --- | --- |
| `php console/yii project/setup` | Prepare runtime directories and entry points, replace key placeholders, and apply pending migrations for a fresh News installation. |
| `php console/yii project/migrate` | Apply pending database, seed, and RBAC migrations for an existing News installation. |

Setup and upgrade show the selected database at the interactive confirmation. For an explicitly configured automation target, pass `--interactive=0`. A canceled confirmation or failed step returns a nonzero exit code. Database and seed migrations run before RBAC. The commands reuse the existing prefixed `system_db_migration` and `system_rbac_migration` history tables.

For isolated tests, use `php tests/bin/yii project/setup --interactive=0` after checking that the configured test database is disposable. The test entry point selects the configured test connection.

The existing Makefile and taskctl setup entry points call starter-kit `app/setup`. Run `project/setup` directly for a complete News installation, including on hosting. For recovery after a failed upgrade, follow the [migration recovery instructions](installation-project.md#migration-recovery).

## Optional dummy data

After `project/setup`, use `php console/yii project-dummy` on a disposable development database to seed the full set. The command requires `YII_ENV=dev` or `YII_ENV=test` and shows the database and table prefix before asking for confirmation. Use `php tests/bin/yii project-dummy` to select the configured test connection.

| Individual route | Data and prerequisites |
| --- | --- |
| `project-dummy/author` | Authors and their social accounts. Requires the default News office and matching social platforms. |
| `project-dummy/staff` | Staff and their social accounts. Also requires job titles for the default office. |
| `project-dummy/office-social-account` | Accounts for the default office. Requires the seeded social platforms. |
| `project-dummy/article` | Published articles, tags and pinned examples. Run the author route first and ensure an active article category exists. |
| `project-dummy/document` | PDF and JPEG documents. Requires document categories for the default office and write access to `storage/web/source`. |
| `project-dummy/about` | Published example pages at `page/about`, `page/Kami`, and `page/kontak`. Each page is inserted only if its slug is available. |

The command reports inserted and skipped rows. On a fresh starter-kit installation, expect the existing About page to be skipped. Existing records and files are preserved on reruns. Setup and migration commands keep dummy data optional. Use these News routes for sample content on a News database.

The Bootstrap4News header lists published pages using their saved titles. Moving a page to draft removes its link from the header.

Document files are written under `storage/web/source/project-dummy/`. Use disposable storage alongside the disposable database for smoke tests. Document visibility flags exercise application access rules. Keep these examples free of sensitive material because the local storage source can serve files directly.

## Model generator

The News console configuration registers the short `generator/<action>` route. The Gii generator and its base-model template support selecting project tables and mapping cross-namespace relation targets for generated relations, PHPDoc, validators, and dependency checks. When upgrading the starter kit, check whether its generator provides these capabilities before carrying the overrides forward.

With Composer development dependencies installed, use the `generator` console route against a prepared News database. For the isolated database configured in `TEST_DB_DSN`, run:

```bash
php tests/bin/yii generator/base --dry-run
php tests/bin/yii generator/model-list
php tests/bin/yii generator/model-group master --dry-run --show-code
```

The [configuration](../../console/modules/generator/config/generator.php) defines `master` and `transaction` groups, selects `common\models\project`, and maps user relations to `common\models\User`. Preview and generate `master` first. Then preview and generate `transaction` so the ordinary ArticleTag model can validate its dependency on the generated Tag model. Generation writes require interactive confirmation. Keep custom logic in extended models and queries and regenerate schema-owned base models through the [generator](../../console/modules/generator/README.md).
