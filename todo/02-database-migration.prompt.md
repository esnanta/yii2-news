# Execute Stage 02 — Database Migration

**Role: WHAT TO DO NEXT.**

Execute only Stage 02 as defined in [02-database-migration.md](02-database-migration.md).

The implementation plan is authoritative for requirements, scope, acceptance criteria, and progress. This prompt defines the execution procedure.

## 1. Read Required Instructions

Before making any changes, read and follow:

- `/.agents/project.md`
- `/AGENTS.md`
- `/.agents/se_principle.md`
- `/.agents/testing_principles.md`
- `/todo/README.md`
- `/todo/starter-kit-migration.md`
- `/todo/01-project-foundation.md`
- `/todo/02-database-migration.md`

Read applicable nested AGENTS.md files and existing documentation under `/docs/project/`.

Review the audit findings, pinned commit references, unresolved decisions, and verification results from Stage 01.

The maintainer's explicit approval to execute Stage 02 must include the creation, relocation, and modification of project migrations within the existing plan scope.

Obtain additional approval for changes outside that scope.

## 2. Verify Repository and Prerequisites

Run from the repository root:

```bash
git branch --show-current
git status --short
git remote -v
git rev-parse HEAD
git rev-parse origin/main
```

Requirements:

- The current working branch must be `dev`.
- Use `main` as the read-only reference for the existing Yii2 News implementation.
- Use the verified starter-kit baseline established during Stage 01.
- Preserve unrelated working-tree changes.
- Do not automatically reset, stash, clean, merge, rebase, or switch branches.
- Do not modify `main`.

Verify that Stage 01 has been completed and that its findings are available.

If Stage 01 remains incomplete or a critical prerequisite is missing, report the condition and stop before implementation.

## 3. Inspect Existing Migration Implementation

Inspect the migration directories in:

- Yii2 News `main`.
- Yii2 News `dev`.
- The verified upstream starter-kit baseline.

Review:

```text
common/migrations/db/
common/migrations/rbac/
common/migrations/project/
```

Also inspect:

```text
console/config/console.php
console/config/bootstrap.php
console/controllers/AppController.php
console/controllers/RbacMigrateController.php
console/modules/generator/config/generator.php
console/modules/generator/config/project-persistance.php
```

Inspect additional migration controllers, setup configuration, and database configuration where applicable.

Determine:

- Existing migration directories.
- Migration discovery mechanisms.
- Migration class names.
- Migration history table names.
- Database table prefixes.
- Execution order.
- Dependencies between migrations.
- Existing project migration support.
- Differences between the legacy and starter-kit database structures.

Do not assume that the existence of a migration directory means that the console automatically executes its contents.

## 4. Classify Migration Files

Classify each relevant migration as one of the following:

| Classification | Meaning |
| --- | --- |
| KEEP | Preserve the original starter-kit migration |
| MOVE | Relocate an existing project migration without changing its identity or behavior |
| ADD | Create a new forward-only project migration |
| REVIEW | Resolve compatibility or dependency concerns before proceeding |
| EXCLUDE | Do not port a migration that is confirmed to be unnecessary |

Record the inventory in `/todo/02-database-migration.md`.

Use a table containing:

| Migration | Current location | Target location | Classification | Dependency or risk |
| --- | --- | --- | --- | --- |

Inspect migration contents before classification.

Do not classify migrations solely by their filenames or timestamps.

## 5. Preserve Original Starter Kit Migrations

The following directories must retain their original starter-kit migrations:

```text
common/migrations/db/
common/migrations/rbac/
```

Compare migration files against the verified starter-kit baseline using Git blob hashes or equivalent content comparisons.

Do not:

- Modify original starter-kit migration files.
- Rename original starter-kit migration classes.
- Remove original starter-kit migrations.
- Add Yii2 News migrations directly to these directories.
- Rewrite migration history to conceal incompatibilities.

If an upstream migration conflicts with the Yii2 News schema, document the conflict and propose a project-specific solution.

Do not modify the upstream migration to resolve it.

## 6. Relocate Project Migrations

Use the following structure:

```text
common/migrations/
├── db/
├── rbac/
└── project/
    ├── db/
    ├── seed/
    ├── rbac/
    └── dummy/
```

Directory responsibilities:

- `project/db/`: database structures, schema changes, data transformations, constraints, and indexes.
- `project/seed/`: required initial project data and configuration.
- `project/rbac/`: project-specific roles, permissions, and authorization assignments.
- `project/dummy/`: optional development and demonstration data.

Use the migration inventory to selectively port project migrations from `main`.

The known legacy migration candidates include:

```text
m260405_100000_widget_image.php
m260420_100000_create_news_domain_tables.php
m260420_100100_alter_article_schema_for_news.php
m260420_100200_add_news_relations_and_indexes.php
m260420_100300_seed_news_domain_defaults.php
m260420_100400_seed_news_key_storage_settings.php
m260420_100500_backfill_article_category_deleted_by.php
m260521_213000_seed_footer_menu_text_block.php
m260522_120000_rename_social_platform_and_social_account_columns.php
m260524_120000_seed_footer_site_links_text_block.php
m260406_090000_init_content_menu_permissions.php
```

This list is a reference, not an exhaustive or authoritative inventory. Confirm it against the pinned legacy source.

Preserve existing migration filenames, class names, and historical migration bodies.

Do not rename or consolidate previously applied migrations.

For migrations containing mixed schema and seed responsibilities, preserve their historical behavior and choose a location that maintains execution dependencies.

Do not split historical migrations merely to obtain a cleaner directory structure.

## 7. Preserve Migration History

Inspect both the legacy and starter-kit migration history mechanisms.

The existing configuration may include:

```text
system_db_migration
system_rbac_migration
```

Verify actual table names after applying the configured database table prefix.

Determine whether the starter-kit baseline also supports separate project migration history tables.

Relocating a migration file must not cause an already applied migration to execute again.

Prepare an explicit migration history compatibility strategy covering:

1. Fresh installation.
2. Existing Yii2 News installation.
3. Existing starter-kit installation.
4. Interrupted or partially completed upgrades.

Prefer retaining migration identities and existing history wherever practical.

If separate project migration history tables are required, define a safe reconciliation procedure.

Do not:

- Truncate migration history tables.
- Delete migration history records indiscriminately.
- Mark unapplied migrations as applied.
- Insert migration history records without verifying the corresponding database state.
- Replay migrations that have already been applied.

If history reconciliation is ambiguous, report the affected migration and required maintainer decision.

Keep the implementation of new console orchestration commands within Stage 03.

## 8. Inspect Database Schema and Existing Data

Where a safe development database or sanitized legacy database is available, inspect:

- Tables and columns.
- Data types and column lengths.
- Nullability.
- Default values.
- Primary keys.
- Foreign keys.
- Unique constraints.
- Indexes.
- Existing migration history.
- Existing data integrity.

Use the configured table prefix rather than assuming a physical prefix such as `t_`.

Review the legacy Yii2 News schema for at least:

```text
article
article_category
article_attachment
article_tag
tag
author
author_social_account
office
office_social_account
staff
staff_social_account
job_title
social_platform
document
document_category
widget_image
```

Confirm which tables are subject to the generator persistence contract.

Do not expose database credentials or sensitive record contents in documentation or command output.

Do not connect to or modify a production database.

If no representative database is available, distinguish source-derived findings from verified database observations.

## 9. Follow the Generator Persistence Contract

Read the actual contract defined in:

```text
console/modules/generator/config/project-persistance.php
```

Also inspect the corresponding generator settings:

```text
console/modules/generator/config/generator.php
```

Treat the current generator contract as the authoritative persistence specification.

Adapt the project database to the contract.

Do not weaken the generator validation to accommodate legacy schemas.

For applicable project tables, verify the following attributes:

| Column | Required contract |
| --- | --- |
| `id` | Primary key satisfying the configured key contract |
| `created_at` | NOT NULL |
| `created_by` | Nullable |
| `updated_at` | Nullable |
| `updated_by` | Nullable |
| `is_deleted` | NOT NULL, default 0 |
| `deleted_at` | Nullable |
| `deleted_by` | Nullable |
| `verlock` | NOT NULL, default 0 |
| `uuid` | NOT NULL, length 36 |

Use the exact permitted data types and primary-key rules implemented by the generator.

Use BIGINT for optimistic locking where appropriate and consistent with the persistence contract.

Verify that existing records satisfy the required constraints before enforcing them.

Do not modify the persistence contract, generator implementation, or generator configuration during this stage.

## 10. Preserve Ordinary Persistence Tables

Do not apply the versioned persistence contract indiscriminately to every database table.

In particular, inspect the `article_tag` pivot table.

Its existing composite primary key is:

```text
article_id
tag_id
```

Preserve ordinary Yii2 persistence for this table if it remains appropriate.

Do not introduce unnecessary:

- Surrogate primary keys.
- UUID columns.
- Audit columns.
- Optimistic locking.
- Soft-delete columns.

Apply the same reasoning to other infrastructure, pivot, or association tables.

Document the persistence classification of each relevant project table.

## 11. Create Forward Normalization Migrations

Create new migrations under:

```text
common/migrations/project/db/
```

Use appropriate migration timestamps and descriptive class names.

Create focused migrations that bring existing project tables into compliance with the generator contract.

Do not rewrite previously applied migration bodies.

Where normalization is necessary, follow this order:

1. Inspect existing constraints and data.
2. Identify incompatible or missing values.
3. Backfill or repair data using an approved policy.
4. Validate the resulting data.
5. Apply NOT NULL constraints and default values.
6. Verify the final schema.

Ensure migration dependencies are explicit and compatible with fresh installation and existing installations.

Avoid unnecessary database restructuring.

## 12. Normalize Audit Attributes

Review legacy audit behavior and existing database values before changing audit columns.

Handle `created_at` values using reliable historical evidence where available.

Possible sources may include existing creation, publication, update, or related historical timestamps, provided their use is justified for the specific table.

Do not silently assign the current time to all records with missing creation timestamps.

If historical creation timestamps cannot be recovered, document the affected records and obtain approval for the fallback policy.

Preserve valid historical timestamps.

Inspect the timezone assumptions used by:

- Legacy migrations.
- Legacy Yii2 News models.
- MySQL connection and session configuration.
- Starter-kit AuditBehavior.

Ensure that conversions do not unintentionally shift existing timestamps.

Use the starter-kit persistence convention for newly normalized data while preserving the meaning of historical values.

Review `deleted_by = 0` and determine whether it represents a legacy sentinel value.

Normalize confirmed sentinel values to NULL where appropriate.

Do not discard valid user identifiers or deletion history.

## 13. Normalize UUID, Version, and Soft Delete

### UUID

Preserve existing valid UUID values.

Generate UUID values for records with missing UUIDs where required.

Inspect duplicate, empty, malformed, and invalid-length values.

Do not regenerate all UUID values indiscriminately.

If existing UUIDs are referenced externally, preserve those references.

Verify uniqueness where required by the project or existing schema.

Do not add a unique constraint without checking existing data and intended semantics.

### Optimistic Locking

Normalize missing `verlock` values to `0` where appropriate.

Preserve existing valid non-negative versions.

Set the required default and NOT NULL constraint.

Do not reset all record versions.

Inspect invalid or overflowing version values and report unresolved cases.

### Soft Delete

Normalize missing `is_deleted` values only after determining their legacy meaning.

Preserve existing deletion states and historical audit information.

Set the required default and NOT NULL constraint.

Do not automatically restore deleted records.

Do not permanently delete existing records.

## 14. Preserve Article and Domain Semantics

Inspect the legacy database semantics for:

- Article publication status.
- Draft status.
- Published timestamps.
- Pinned articles.
- View counters.
- Author references.
- Article categories.
- Attachments.
- Tags and pivot relationships.
- Document references.
- Office and staff relationships.
- Social accounts.
- Widget images.

Pay particular attention to the difference between starter-kit and legacy article status values.

Do not silently change stored business values merely to match starter-kit defaults.

Preserve current Yii2 News behavior unless an explicit change has been approved.

If a data transformation is necessary, make it an explicit, documented migration.

Model behavior, constants, query scopes, and application-level compatibility will be implemented in subsequent stages.

## 15. Validate Relationships and Constraints

Inspect existing foreign keys, indexes, unique constraints, and relationship data.

Check for:

- Orphaned foreign keys.
- Duplicate values.
- Invalid references.
- Missing parent records.
- Incompatible column types.
- Inconsistent nullability.
- Conflicting constraint or index names.

Preserve existing valid relationships.

Do not resolve orphaned records by silently deleting them.

Do not introduce destructive cascading behavior without verifying its intended semantics.

Avoid disabling foreign-key checks merely to bypass data integrity problems.

If a new constraint cannot be safely applied, document the conflict and obtain approval for the proposed repair.

## 16. Verify Migration Execution Order

Build the effective execution order for:

- Original starter-kit database migrations.
- Project database migrations.
- Project seed migrations.
- Original starter-kit RBAC migrations.
- Project RBAC migrations.
- Optional dummy migrations.

Determine actual dependencies rather than assuming directory order is sufficient.

Some historical seed migrations may depend on an intermediate schema state. Preserve their ordering relative to schema migrations.

Identify any dependency on models or application classes that have not yet been ported.

Avoid introducing dependencies on future generated models into new database migrations.

Prefer migration commands, SQL, and Yii Query Builder for schema and data transformations.

Record the required execution sequence for Stage 03.

Do not implement a new project setup command or modify global console migration orchestration in this stage.

Temporary test-only execution mechanisms must not become undocumented production commands.

## 17. Test Fresh Installation

Use a disposable development or test database.

Verify the database target before executing any migration.

Apply the original starter-kit migrations and project migrations using the verified execution sequence and history configuration.

Verify:

- Required tables are created.
- Columns match expected definitions.
- Foreign keys and indexes are valid.
- Required seed data exists.
- Migration history is consistent.
- Applicable project tables satisfy the generator persistence contract.
- Dummy data is not installed automatically.

Run the migration sequence a second time.

Confirm that no already applied migration is executed again.

Do not use an existing operational database for this test.

## 18. Test Existing Database Upgrade

Use a disposable copy of a representative sanitized legacy database.

Before applying the new project migrations, record:

- Table row counts.
- Primary keys.
- Relevant relationships.
- Existing UUIDs.
- Existing optimistic-lock versions.
- Deletion states.
- Representative timestamps.
- Migration history.

Apply the project migration upgrade sequence.

Verify the same properties afterward.

Confirm that:

- Existing records are preserved.
- Existing primary keys remain valid.
- Existing relationships remain intact.
- Historical migration classes are not replayed.
- Existing valid UUIDs and version values are preserved.
- Historical timestamp meanings are preserved.
- Required persistence constraints are satisfied.
- A second migration execution does not repeat applied operations.

If no representative legacy database is available, record this verification as blocked or pending.

Do not claim that existing database upgrades are safe solely because fresh installation succeeds.

## 19. Validate Against the Generator

Use the actual persistence schema validator from:

```text
console/modules/generator/config/project-persistance.php
```

Validate every applicable project table against the current contract.

Where supported by the existing environment, inspect:

```bash
php console/yii generator/base --dry-run
php console/yii generator/model-list
```

Be aware that `generator/model-list` respects excludedTables and may omit incompatible tables.

An omitted table is not evidence that the table passed validation.

Some modified starter-kit tables, including article-related tables, may remain excluded by the default generator configuration until Stage 04.

Validate those tables directly using the persistence contract without changing generator configuration.

Record the result for each applicable table.

Do not generate or regenerate model files during this stage.

Do not use `--force`.

## 20. Review Migration Failure and Recovery

Inspect `safeUp()`, `safeDown()`, `up()`, and `down()` behavior where relevant.

Do not assume MySQL DDL operations are fully transactional merely because they are executed inside `safeUp()`.

Evaluate:

- Partial migration failures.
- Implicit DDL commits.
- Failed backfill operations.
- Constraint application failures.
- Migration rerun behavior.
- Recovery procedures.
- Backup requirements.

Use safe preflight checks where appropriate.

For irreversible data transformations, do not provide a misleading rollback implementation.

Document actual recovery limitations and the required backup or restoration procedure.

Do not execute destructive rollback tests outside a disposable database.

## 21. Update Project Documentation

Keep documentation concise.

Update `/docs/project/README.md` if a new documentation page is required.

Update `/docs/project/starter-kit-overrides.md` only if an actual approved modification to an original starter-kit file has been made.

Document essential migration and persistence information in `/docs/project/migrations.md` if it is needed for project maintenance.

Include only:

- Project migration directory responsibilities.
- Database persistence conventions.
- Required migration ordering.
- Existing database upgrade precautions.
- Important recovery limitations.

Do not duplicate the detailed implementation inventory from the Stage 02 plan.

Do not document proposed Stage 03 console commands as implemented.

## 22. Update Implementation Plans

Update:

```text
todo/02-database-migration.md
todo/starter-kit-migration.md
```

Record:

- Pinned source references.
- Migration inventory.
- Migration history compatibility strategy.
- Migration dependencies and execution order.
- Persistence classification for project tables.
- Existing schema incompatibilities.
- New normalization migrations.
- Backfill policies.
- Required maintainer decisions.
- Actual verification results.
- Pending checks.
- Blockers.

Update checklist items based on actual evidence.

Update the Stage 02 status in the master plan.

Do not mark subsequent stages as completed.

## 23. Allowed Changes

The expected implementation scope is limited to:

```text
common/migrations/project/db/
common/migrations/project/seed/
common/migrations/project/rbac/
common/migrations/project/dummy/
docs/project/
todo/02-database-migration.md
todo/starter-kit-migration.md
```

Additional focused migration verification files under the existing test structure may be created if required by the approved scope and applicable testing instructions.

Do not modify:

- Original starter-kit database migrations.
- Original starter-kit RBAC migrations.
- Application models.
- Generated base models.
- Generator implementation.
- Generator configuration.
- Persistence contract.
- Backend controllers and views.
- Frontend implementation.
- API implementation.
- Composer or npm dependencies.
- Global console setup and orchestration.
- Docker or CI configuration.
- Root README.md.
- AGENTS.md.
- Files under `.agents/`.
- `todo/README.md`.
- Other implementation plans.

If an additional modification is necessary, explain the reason and obtain approval before proceeding.

## 24. Final Verification

Run appropriate syntax checks on every added or modified PHP migration.

Run:

```bash
git diff --check
git status --short
git diff
```

Inspect new, untracked migration and documentation files separately.

Compare original starter-kit migration files against the verified baseline.

Ensure that:

- Original starter-kit migrations remain unchanged.
- Historical project migrations preserve their identities and behavior.
- New database changes are isolated under project migrations.
- No generator or application model files have been modified.
- No prohibited Mootensai persistence implementation has been introduced.
- No unrelated source files have changed.
- All changes remain on `dev`.

Record actual commands and their outcomes.

Do not report unexecuted or blocked checks as successful.

## 25. Final Report

At the end of Stage 02, provide a concise report containing:

1. Repository and branch status.
2. Migration inventory and target directories.
3. Preserved starter-kit migration verification.
4. Migration history compatibility strategy.
5. New persistence normalization migrations.
6. Data backfill and transformation policies.
7. Final persistence contract validation results.
8. Fresh installation verification.
9. Existing database upgrade verification.
10. Migration recovery limitations.
11. Files created or modified.
12. Actual verification commands and results.
13. Pending checks, blockers, and unresolved decisions.
14. Required execution order and prerequisites for Stage 03.

Mark Stage 02 as complete only when its acceptance criteria are supported by actual evidence.

If critical verification remains blocked, report Stage 02 as partial or blocked.

Do not commit or push any resulting changes.

Do not merge into `main`.

Do not execute Stage 03.

**Stop after completing and reporting Stage 02.**
