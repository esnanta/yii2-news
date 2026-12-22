# Execute Stage 03 — Console Integration

**Role: WHAT TO DO NEXT.**

Execute only Stage 03 as defined in [03-console-integration.md](03-console-integration.md).

The implementation plan is authoritative for requirements, scope, acceptance criteria, and progress. This prompt defines the execution procedure.

## 1. Execution Policy — No Terminal Execution

The maintainer executes all terminal commands manually.

Codex must not execute terminal commands, shell commands, scripts, or subprocesses.

This restriction includes, but is not limited to:

- Git commands.
- PHP console commands.
- Database commands and SQL scripts.
- Composer commands.
- npm commands.
- Docker commands.
- Make and taskctl commands.
- Migration commands.
- Generator commands.
- PHP lint commands.
- Codeception and other testing commands.
- Shell scripts and command-line utilities.

Use available non-terminal file inspection and editing tools to inspect and modify repository files.

Do not bypass this restriction by executing commands through another tool, subprocess, runtime, or generated program.

When terminal execution is required:

1. Prepare the exact commands or script for the maintainer.
2. Explain the purpose of the commands.
3. State the required working directory and prerequisites.
4. Identify any database, filesystem, or configuration changes.
5. Explain the expected result.
6. Stop and wait for the maintainer to report the actual output.
7. Analyze the reported output before continuing.

Do not assume that a command has been executed successfully.

Do not report unexecuted verification as passed.

If a required file inspection cannot be performed without terminal execution, provide the necessary read-only inspection commands to the maintainer.

## 2. Read Required Instructions

Before making any changes, read and follow:

- `/.agents/project.md`
- `/AGENTS.md`
- `/.agents/se_principle.md`
- `/.agents/testing_principles.md`
- `/todo/README.md`
- `/todo/starter-kit-migration.md`
- `/todo/01-project-foundation.md`
- `/todo/02-database-migration.md`
- `/todo/03-console-integration.md`

Read applicable nested AGENTS.md files and relevant existing documentation under `/docs/project/`.

Review the actual findings and verification results from Stage 02.

Do not modify the upstream AGENTS.md or existing software engineering and testing principles.

The maintainer's explicit instruction to execute Stage 03 constitutes approval of its existing implementation scope only.

Obtain additional approval for changes outside that scope or operations restricted by repository instructions.

## 3. Verify Branch and Stage Prerequisites

Provide the following read-only commands to the maintainer if the current branch and working-tree status cannot be verified through available non-terminal tools:

```bash
git branch --show-current
git status --short
git rev-parse HEAD
```

Do not execute these commands.

Requirements:

- The working branch must be `dev`.
- Use `main` as the read-only reference for legacy Yii2 News functionality.
- Use the starter-kit baseline established during Stage 01.
- Preserve unrelated working-tree changes.
- Do not modify `main`.
- Do not automatically switch branches, reset, stash, clean, merge, or rebase.

Verify that Stage 02 has been completed and that the following information is available:

- Final project migration directory structure.
- Migration inventory.
- Migration execution order.
- Migration history compatibility strategy.
- Database persistence contract verification.
- Fresh installation and existing database upgrade results.
- Remaining blockers or unresolved database decisions.

If a critical prerequisite is missing, report it and stop before implementation.

Do not silently resolve incomplete Stage 02 work within Stage 03.

## 4. Inspect Existing Console Implementation

Inspect the current implementation in `dev` and relevant legacy functionality in `main`.

Review at least:

```text
console/config/console.php
console/config/bootstrap.php
console/controllers/AppController.php
console/controllers/RbacMigrateController.php
console/controllers/DbController.php
console/modules/generator/
common/config/
common/migrations/
```

Inspect DbController from `main` if it does not exist in `dev`.

Also inspect relevant setup and deployment entry points, including existing Makefile, taskctl, Docker, and hosting configuration.

Determine:

- Existing console routes.
- Registered controllers and modules.
- Existing setup workflows.
- Database migration commands.
- RBAC migration commands.
- Project migration support.
- Seed and dummy migration mechanisms.
- Migration history tables.
- Database connection resolution.
- Environment configuration mechanisms.
- Exit-code handling.
- Existing development and maintenance commands.

Do not assume that documented legacy commands remain compatible with the current starter kit.

## 5. Prepare Console Command Inventory

Prepare an inventory of existing and proposed console commands.

Record the inventory in:

`/todo/03-console-integration.md`

Use the following classifications:

| Classification | Meaning |
| --- | --- |
| KEEP | Preserve an existing starter-kit command |
| PORT | Bring useful functionality from main into dev |
| REFACTOR | Adapt an existing command to the new architecture |
| ADD | Introduce a command only when required |
| REMOVE | Do not retain obsolete functionality |
| REVIEW | Requires further evidence or maintainer approval |

Use a table containing:

| Command | Current implementation | Classification | Proposed behavior | Risk or dependency |
| --- | --- | --- | --- | --- |

Distinguish existing commands from proposed commands.

Reuse existing commands before introducing new routes.

Do not create multiple commands that perform the same operation without a concrete requirement.

Present necessary design decisions and scope changes to the maintainer before implementing them.

## 6. Preserve Starter Kit Console Functionality

Preserve existing starter-kit commands and their behavior wherever compatible.

Prefer project-specific additions over direct modifications to upstream files.

Do not replace the entire starter-kit AppController with the legacy Yii2 News version.

Do not recreate functionality that already exists in the starter kit.

If integration requires modifying an original starter-kit file:

- Make the smallest necessary change.
- Preserve unrelated upstream behavior.
- Explain the reason.
- Document the modification under `/docs/project/starter-kit-overrides.md`.

Do not introduce an unnecessary console abstraction or service hierarchy.

Follow Yii2 console conventions, KISS, YAGNI, and DRY.

## 7. Integrate Project Migration Execution

Use the migration structure and dependency order established during Stage 02.

The expected project directories are:

```text
common/migrations/project/db/
common/migrations/project/seed/
common/migrations/project/rbac/
common/migrations/project/dummy/
```

Ensure the console can execute the required migration groups using the correct history configuration.

The actual execution order must follow Stage 02 findings rather than a newly assumed directory order.

Preserve historical dependencies between schema changes, seed data, and RBAC migrations.

Requirements:

- Original starter-kit migrations remain supported.
- Project database migrations are discoverable.
- Required seed migrations execute correctly.
- Project RBAC migrations execute correctly.
- Dummy migrations remain optional.
- Previously applied migrations are not replayed.
- Existing migration history remains valid.
- A second migration run does not repeat applied operations.

Do not rename or modify historical migrations as part of this stage.

Do not change the database persistence contract.

If migration history reconciliation requires new database transformations outside the approved scope, report the requirement and obtain approval before proceeding.

## 8. Review Migration History Compatibility

Inspect the actual migration history configuration.

Existing history tables may include:

```text
system_db_migration
system_rbac_migration
```

Verify the actual names and configured table prefixes.

Determine whether project migration groups use existing history tables or dedicated project history tables, according to Stage 02 decisions.

Do not create separate migration history tables merely because project migrations use separate directories.

Do not replay previously applied legacy migrations.

Do not:

- Truncate migration history tables.
- Delete existing migration history records indiscriminately.
- Mark unapplied migrations as applied.
- Conceal migration failures by modifying migration history.

Implement only the approved migration history compatibility strategy.

If the strategy cannot be implemented safely within Stage 03, report the blocker.

## 9. Integrate Application Setup

Inspect the existing:

```text
console/controllers/AppController.php
```

Review the current `app/setup` behavior and all operations it invokes.

Preserve existing setup responsibilities where appropriate, including:

- Writable directory preparation.
- Executable file preparation.
- Application key generation.
- Starter-kit database migrations.
- Starter-kit RBAC migrations.

Integrate the required project migration sequence with the smallest practical change.

Distinguish fresh setup from existing database upgrade behavior.

Do not regenerate valid application secrets during routine upgrades.

Do not execute dummy migrations as part of ordinary setup.

Do not silently broaden filesystem permissions beyond existing approved behavior.

Do not continue setup after a required operation fails.

Ensure every required operation returns or propagates an appropriate exit code.

Avoid duplicating project migration execution logic between AppController and DbController.

Use a simple shared implementation only if concrete duplication justifies it.

## 10. Review Legacy DbController

Inspect:

```text
console/controllers/DbController.php
```

from the legacy `main` branch.

Evaluate the existing actions individually:

| Legacy command | Responsibility |
| --- | --- |
| `db/create` | Create configured databases and run migrations |
| `db/drop` | Drop configured databases |
| `db/migrate` | Run migrations for selected targets |
| `db/migrate-down` | Roll back migrations for selected targets |

Do not copy DbController wholesale.

Port only functionality required by the project.

Review:

- Current starter-kit alternatives.
- Actual local development requirements.
- Shared-hosting limitations.
- Database creation privileges.
- Database target selection.
- Environment configuration.
- Migration history handling.
- Exit-code propagation.
- Destructive operation safeguards.

Do not retain obsolete migration paths such as:

```text
@common/migrations/db/retread
@common/migrations/rbac/retread
```

Use the approved project migration structure.

Record which legacy commands will be retained, refactored, or excluded.

## 11. Database Target Selection

If database-management commands support multiple targets, inspect the actual application configuration for:

- Main database.
- Test database.
- Database DSN.
- Username.
- Password.
- Charset.
- Table prefix.
- Environment-specific configuration.

Preserve explicit database target selection.

Do not silently select all configured databases for destructive operations.

Do not silently fall back from an unavailable test database to the main database.

Reject missing, invalid, or ambiguous target configuration.

Validate database identifiers before constructing SQL.

Use native Yii2 configuration and environment-loading mechanisms wherever practical.

Do not introduce another custom `.env` parser unless an actual compatibility requirement justifies it.

Never expose passwords, application secrets, or complete sensitive connection strings in logs or documentation.

## 12. Connection and Component Consistency

When switching database connections for maintenance or test operations, inspect dependencies using the active database connection.

Review at least:

- Yii application `db` component.
- RBAC `authManager`.
- Database log targets.
- Migration controllers.
- Table-prefix configuration.
- Other components that depend on the active database.

Ensure migrations, RBAC operations, and migration history queries use the intended database.

Avoid accidentally writing to the main database while processing the test target.

Restore original application component state after temporary database switching, including failure paths.

Use `try/finally` where appropriate.

Prefer the simplest reliable solution supported by Yii2.

## 13. Migration Exit Codes and Failure Propagation

Inspect every use of:

```php
Yii::$app->runAction()
```

and controller-level:

```php
$this->runAction()
```

Do not ignore the return value of migration or setup actions.

Ensure that:

- A failed required migration stops the dependent execution sequence.
- A failed schema migration prevents dependent seed or RBAC operations.
- Cancellation is not reported as successful completion.
- An exception produces an appropriate non-zero exit code.
- An unsuccessful child action produces an appropriate non-zero exit code.
- Success messages are displayed only after successful completion.
- Required setup failures are propagated to the calling process.

Inspect actual Yii2 action return contracts instead of assuming that every action returns the same type.

If multiple database targets are supported, report results separately and return an overall failure when any required target fails.

Do not suppress errors merely to continue setup.

## 14. Seed Migration Policy

Required project seed migrations must be included in the approved installation and upgrade workflow.

Ensure that:

- Required seed data is available when dependent features need it.
- Historical seed migrations are not replayed.
- Existing user-managed configuration is not unnecessarily overwritten.
- Seed ordering follows Stage 02 findings.
- Migration history records successful execution.

Do not implement seed execution by manually replaying historical migration classes outside the migration history mechanism.

Do not confuse required seed data with optional demonstration data.

## 15. Dummy Data Policy

Dummy data must be explicit and development-only.

Review the existing starter-kit:

```text
app/demo-data
```

command and any project dummy migrations.

Determine whether the command remains compatible with the modified article database schema and future generated domain models.

Do not use incompatible starter-kit Article or ArticleCategory models to populate the modified database.

Do not implement future domain models during Stage 03.

If demo-data compatibility depends on Stage 04 or Stage 05, document the dependency and prevent unsafe usage until it is resolved.

Requirements:

- Ordinary installation does not load dummy data.
- Ordinary upgrades do not load dummy data.
- Production execution is rejected.
- The target environment and database are validated.
- Dummy execution requires an explicit maintainer action.

Reuse existing mechanisms whenever practical.

## 16. Destructive Commands and Rollback

Review existing destructive commands, including where applicable:

```text
app/drop
app/truncate
db/drop
db/migrate-down
```

Do not introduce new destructive commands without a concrete requirement and approval.

Do not provide destructive commands as part of normal installation or verification scripts.

If a destructive command is retained, require appropriate safeguards:

- Explicit database target.
- Validated database identity.
- Appropriate environment restrictions.
- Clear description of the operation.
- Explicit interactive confirmation.
- Protection against accidental execution on operational databases.
- Non-zero exit status when execution fails.

Do not allow a force option or non-interactive mode to bypass required safeguards.

Do not implement automatic destructive rollback following migration failure.

Review rollback dependencies across migration groups.

Account for MySQL DDL implicit commits and irreversible data transformations.

Document cases where restoring a verified database backup is safer than rolling back migrations.

If correcting an existing upstream destructive command requires a change outside Stage 03 scope, report the risk and obtain approval rather than silently altering it.

## 17. Define the Final Console Command Set

Choose the smallest console command set that satisfies the approved project requirements.

Do not assume that the following proposed routes must all be implemented:

```text
project/setup
project/migrate
project/rbac
project/seed
project/dummy
project/check
```

These are possible command names, not mandatory requirements.

Prefer existing starter-kit console routes when they provide the necessary functionality.

For each retained or added command, define:

- Route.
- Purpose.
- Arguments and options.
- Database target behavior.
- Required environment.
- Migration history behavior.
- Exit-code behavior.
- Safety restrictions.
- Example usage.

Avoid introducing aliases or duplicate commands unless required for compatibility.

## 18. Implement Approved Changes

After completing the inspection and obtaining approval for any necessary scope changes, implement only the approved Stage 03 changes.

Use non-terminal file editing tools.

Keep implementation focused on:

- Console command integration.
- Migration orchestration.
- Database target validation.
- Migration history compatibility.
- Failure propagation.
- Required console documentation.
- Focused verification tests.

Do not generate application models.

Do not modify the generator.

Do not port backend or frontend features.

Do not perform general application refactoring.

Do not modify deployment infrastructure or package dependencies without the required approval.

## 19. Prepare Manual Verification Scripts

Codex must prepare verification commands but must not execute them.

Provide verification in separate, manageable phases.

Do not provide one large script that performs all operations without allowing the maintainer to review intermediate results.

### Phase A — Read-only Preflight

Prepare commands to verify:

- Current Git branch.
- Working-tree status.
- PHP version.
- Required PHP extensions.
- Existing dependencies.
- Available console routes.
- Relevant configuration availability.

Do not print `.env` contents or application secrets.

### Phase B — Syntax and Static Verification

Prepare PHP lint commands for the exact PHP files created or modified.

Prepare relevant Git diff verification commands.

Include focused checks for obsolete migration paths and unresolved legacy references where appropriate.

### Phase C — Fresh Installation Verification

Prepare a script for a disposable, explicitly verified development or test database.

The script must use the actual implemented console routes.

Verify:

- Starter-kit migrations.
- Project database migrations.
- Required seed migrations.
- RBAC migrations.
- Migration history.
- Failure propagation.
- Absence of automatically loaded dummy data.

Do not include database drop or truncate commands.

### Phase D — Repeated Migration Verification

Prepare commands to execute the approved migration sequence again.

The expected result is that no already applied migration is replayed.

### Phase E — Legacy Database Upgrade Verification

Prepare commands for a disposable copy of a representative sanitized legacy database.

Verify database history compatibility and data preservation according to Stage 02 findings.

Do not use an operational database.

### Phase F — Focused Console Tests

Prepare commands for relevant existing or newly added console tests.

Follow the repository testing instructions.

Do not run multiple suites concurrently if they share the same test database.

### Phase G — Final Repository Verification

Prepare commands to verify the final diff, changed-file list, and branch status.

Do not include commit or push commands.

## 20. Manual Script Requirements

Every script or command block provided to the maintainer must include:

1. Purpose.
2. Required working directory.
3. Environment prerequisites.
4. Whether the operation is read-only or modifies state.
5. Required database target, where applicable.
6. Exact commands.
7. Expected output or observable result.
8. Conditions requiring the maintainer to stop.
9. Information to report back to Codex.

Use actual command names discovered or implemented in the repository.

Do not provide executable commands containing unresolved placeholders unless the maintainer is explicitly instructed to replace them before execution.

Separate local and Docker commands if both workflows are supported.

Do not assume Docker, taskctl, or Make is installed.

Use fail-fast shell behavior where appropriate.

Do not hide failed exit codes behind shell pipelines.

Avoid commands that expose credentials.

Do not install packages, modify infrastructure, or perform destructive database operations through verification scripts without explicit approval.

## 21. Wait for Maintainer Results

After providing a verification phase:

- Stop and wait for the maintainer to run the commands.
- Request the actual output and any error messages.
- Ask the maintainer to redact sensitive information.
- Analyze the reported results.
- Identify the root cause of any failure before changing code.
- Apply focused corrections through non-terminal editing tools.
- Provide revised commands for the maintainer to run.

Do not advance to a dependent verification phase until its prerequisites are satisfied.

Do not repeatedly provide the entire verification sequence when only one focused check needs to be repeated.

Do not mark a verification item as successful without reported evidence.

If execution cannot be performed, record the check as pending or blocked.

## 22. Update Project Console Documentation

Create or update:

```text
docs/project/console.md
```

Use the title:

`Project Console Commands`

Keep the documentation concise.

Document only commands that actually exist after implementation.

For each relevant command, include its purpose, arguments, options, prerequisites, safety restrictions, and usage examples.

Suggested sections:

```text
# Project Console Commands

## Application Setup

## Database Migrations

## RBAC Migrations

## Seed and Dummy Data

## Database Maintenance

## Model Generator

## Important Safety Notes
```

Include sections only when applicable.

Reference the existing starter-kit generator documentation rather than duplicating it.

Do not document planned Stage 04 generator functionality as already implemented.

Update:

```text
docs/project/README.md
```

to reference the console documentation.

If an original starter-kit file was modified, update:

```text
docs/project/starter-kit-overrides.md
```

Use a relevant heading and explain the reason and future upgrade implications.

Do not create unrelated documentation files.

## 23. Update Implementation Plans

Update:

```text
todo/03-console-integration.md
todo/starter-kit-migration.md
```

Record:

- Inspected source references.
- Console command inventory.
- Retained and excluded legacy commands.
- Final migration execution sequence.
- Migration history compatibility decisions.
- Database target safeguards.
- Exit-code and failure handling.
- Files created or modified.
- Actual maintainer-reported verification results.
- Pending verification.
- Blockers and unresolved decisions.

Update checklist items only when supported by evidence.

If implementation is finished but manual verification is pending, record that distinction explicitly.

Do not mark Stage 03 as complete merely because source code changes have been written.

Do not modify other implementation plans without approval.

## 24. Allowed Changes

Expected changes are limited to the approved console integration scope, including where necessary:

```text
console/controllers/
console/components/
console/config/
docs/project/console.md
docs/project/README.md
docs/project/starter-kit-overrides.md
todo/03-console-integration.md
todo/starter-kit-migration.md
```

Additional focused console tests may be created under the existing test structure when justified by the approved scope.

Do not create new directories or abstractions merely to match this list.

Do not modify:

- Original starter-kit migrations.
- Historical project migrations.
- Database persistence contract.
- Generator implementation or configuration.
- Common domain models.
- Backend application features.
- Frontend application features.
- API implementation.
- Composer or npm dependencies.
- Docker or CI configuration.
- Root README.md.
- AGENTS.md.
- Files under `.agents/`.
- `todo/README.md`.
- Other implementation plans.

If additional changes are necessary, explain the reason and obtain approval first.

## 25. Final Report

Provide a concise report containing:

1. Verified branch and prerequisites.
2. Existing console implementation findings.
3. Final console command inventory.
4. Migration execution sequence.
5. Migration history compatibility.
6. Database target and safety safeguards.
7. Failure propagation behavior.
8. Files created or modified.
9. Documentation updates.
10. Verification scripts provided to the maintainer.
11. Actual reported verification results.
12. Pending checks and blockers.
13. Prerequisites for Stage 04.

Mark Stage 03 as complete only when its acceptance criteria are supported by actual verification evidence.

Do not execute terminal commands.

Do not commit or push any changes.

Do not merge into `main`.

Do not execute Stage 04.

**Stop after completing and reporting Stage 03.**
