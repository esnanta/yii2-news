# Console Integration

**Role: WHAT TO IMPLEMENT.** Status: complete by maintainer direction. Legacy upgrade verification is deferred to the maintainer.

Master plan: [Starter Kit Migration](starter-kit-migration.md). Dependencies: 02.

## Requirements and scope

Inspect existing dev AppController, migration controller maps, project migration support and main DbController. Reuse existing commands before adding new ones. Wire schema, seed, RBAC and optional dummy migrations into local/hosting setup with correct dependency order and existing history reconciliation. Ensure fresh versus upgrade workflows do not replay seeds or load dummy data in production. Port only useful DbController actions with safe validation; review destructive operations and confirmation requirements. Document real commands, prerequisites and examples in docs/project/console.md.

## Implementation checklist

- [x] Inspect current dev and relevant main/upstream source; record findings and exact refs.
- [x] Confirm prerequisites and obtain approval for this stage and any necessary scope changes.
- [x] Implement only the approved scope on dev.
- [x] Update relevant concise project documentation and override records where applicable.
- [x] Record the maintainer-reported console help, syntax check, fresh setup, and no-op rerun. Update master status.
- [ ] Verify a representative legacy database upgrade (deferred to the maintainer).

## Acceptance criteria

Setup and upgrade invoke all necessary migrations once; dummy is explicit and development-only; existing upstream commands stay compatible; console documentation matches implementation.

## Verification plan

Run console help, fresh setup, repeated upgrade, failure propagation and relevant command tests; verify docs against actual routes.

## Progress and verification results

- Maintainer reported a clean working tree on dev at `5158feaeba7c5602e6243c654a292430bfb30d07`. The reference snapshots are News main `a9991eeda3293b55581df55dffc6d3af2a22d127` and starter-kit `51008f1cd926b17740f36a46744fab06bbc50a58`. Stage 02 was closed with representative MySQL 8.4 verification deferred.
- Existing Makefile and taskctl setup entry points use `app/setup`. News installations explicitly call `project/setup`. The shared console configuration also serves the test entry point, which selects its test connection. Common bootstrap provides the frontend URL alias needed by historical widget seeds. Generator registration remains a Stage 04 prerequisite.
- The project controller configures the DB runner instance with original DB, project DB and project seed locations as one timestamp-ordered list. It then runs starter-kit RBAC and project RBAC as separate single-path passes. It checks the starter-kit roles before project RBAC and verifies that the RBAC manager shares the migration history connection. Both histories retain their original table names, prefixes and class identities.
- The project setup and upgrade routes confirm the configured MySQL schema interactively and stop at the first failure. One confirmation precedes noninteractive Yii child migrations because Yii 2.0.55 reports an internal declined migration confirmation as exit code zero. Project setup skips key generation when keys are already initialized and checks filesystem and key preparation before migrating.
- The maintainer restricted console code changes to `console/controllers/ProjectController.php`. The starter-kit controller map, AppController and RbacMigrateController remain as pinned. See the [console commands](../docs/project/console.md).
- Actual verification: branch and clean tree reported by maintainer before edits. The maintainer ran `php console/yii help project/setup` and `php console/yii help project/migrate`. Yii displayed both route descriptions, usage and options. `php -l console/controllers/ProjectController.php` reported no syntax errors. Post-edit Git verification was skipped at the maintainer's direction. Migration runs and console tests await maintainer results.
- The first fresh-installation attempt stopped during target selection with MySQL error 1049 because `yii2-starter-kit-test` did not exist. The maintainer reported exit code 1. No setup file changes or migrations ran. Fresh verification remains pending until an empty test database is available.
- Fresh setup retry succeeded. The maintainer confirmed the disposable `yii2-starter-test` target and reported `Migrated up successfully.` from `php tests/bin/yii project/setup --interactive=1`.
- The maintainer reran `php tests/bin/yii project/migrate --interactive=1` on the same `yii2-starter-test` database. All three passes reported `No new migrations found`, confirming that the DB/seed, starter-kit RBAC and project RBAC passes found no work to replay.
- The maintainer directed closure of Stage 03 with the legacy upgrade verification deferred. No representative legacy run, injected migration failure check, focused console suite, or direct inspection of migration history and dummy rows was reported. The missing-database attempt verified a failure during target selection only.

## Console inventory

| Command | Current implementation | Classification | Stage 03 behavior | Risk or dependency |
| --- | --- | --- | --- | --- |
| app/setup | Prepares files and keys and calls Yii migrations | KEEP | Existing starter-kit setup route | Use project/setup for combined News setup |
| project/setup | New route | ADD | Prepares files and keys and invokes the News migration sequence | Requires valid MySQL target and accessible application paths |
| project/migrate | New route | ADD | Runs pending DB and seed migrations before RBAC without setup file writes | Uses the configured connection and original history tables |
| migrate/up, migrate/new | Yii DB migration routes | KEEP | Keep starter-kit defaults. Project controller supplies joint paths for its own DB run | Joint chronological execution preserves intermediate schema dependencies |
| rbac-migrate/up, rbac-migrate/new | Starter-kit RBAC routes | KEEP | Keep starter-kit defaults. Project controller invokes a second pass for project RBAC | Existing role history must agree with stored RBAC data |
| app/set-writable, app/set-executable, app/set-keys | Starter-kit setup helpers | KEEP | Reused by project setup, which verifies the resulting permissions and key placeholders | Needs filesystem access |
| app/demo-data | Starter-kit Faker action | REVIEW | Starter-kit route remains unchanged and is outside project setup | Incompatible with normalized News models. No demo or dummy data in project setup |
| app/drop, app/truncate | Starter-kit destructive maintenance actions | REVIEW | Starter-kit routes remain unchanged and outside the project workflow | Omitted from verification workflows |
| app/alter-charset | Starter-kit maintenance action | KEEP | Existing charset maintenance route | Outside normal setup and upgrade workflows |
| db/create, db/drop | Main DbController, defaults to all targets | REMOVE | Provision databases externally and use app/setup | Avoids cross-target mutations and privilege assumptions |
| db/migrate | Main DbController switches multiple components and uses legacy paths | REMOVE | Use project/migrate with the configured environment | Separate test entry point selects test DB explicitly |
| db/migrate-down | Main DbController selects old migration paths for rollback | REMOVE | Use the backup recovery procedure for News normalization | MySQL may commit DDL and normalization is irreversible |
