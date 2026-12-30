# Reusable Project Toolkit and Console Integration

**Status:** Approved design; implementation pending.

## 1. Objective

Make `project/` reusable across compatible Yii2 Starter Kit applications. Centralize project console integration and configuration in `project/`, with a single standalone PHP CLI command. Preserve existing application behavior, MVC files, database schema and migration history.

## 2. Scope and Requirements

### 2.1 Generator

- Keep `project/modules/generator/` and existing routes, namespaces, templates and generation policies unless a focused compatibility fix is necessary.
- Audit all generator source, templates, configuration references, tests and documentation for hardcoded repository names, Yii2 News terminology, domain models, table names, paths and prefixes.
- Remove project-specific assumptions from reusable generator implementation. Keep Yii2 News master/transaction tables and associated domain defaults in `config/generator.php` as the explicit exception.
- Preserve configurable namespaces, view root, table groups, inclusion/exclusion, relations, CRUD permissions, persistence contract and database-configured table prefix (including `t_`). Preserve native ActiveRecord support where no custom contract applies.
- Rename `config/project-persistance.php` to `config/project-persistence.php`; update all references. Do not weaken the persistence contract or change schema to satisfy it.
- Preserve dry-run behavior and existing generated-file ownership rules: application-owned models, controllers, search models and views must not be overwritten during routine generation; schema-owned generated base models may be updated only by explicit generator commands under existing policy.

### 2.2 Console Integration

Target structure:

```text
project/
├── configure.php
├── console/
│   ├── config/
│   │   ├── bootstrap.php
│   │   ├── console.php
│   │   └── migration.php
│   └── controllers/
│       ├── ProjectController.php
│       └── ProjectDummyController.php
├── modules/generator/
├── taskctl.local.yaml
├── taskctl.hosting.yaml
├── README.md
└── console.md
```

- Move project controllers from `console/controllers/` into `project/console/controllers/`; update namespaces and all references. Remove obsolete originals as an explicit one-time refactoring, not during routine configuration.
- Register project-specific controllers explicitly in `project/console/config/console.php` using native Yii2 `controllerMap`. Preserve `project`, `project-dummy` and `generator` routes when applicable. Do not auto-discover controllers or duplicate implementations.
- Keep `console/config/bootstrap.php` and `console/config/console.php` as minimal integration points. Load project bootstrap and merge project configuration without discarding upstream or unrelated settings. Preserve existing command-bus, message, migrate and rbac-migrate mappings.
- Retain native Yii2 controllers for operations requiring application context. PHP CLI is the standalone configuration entry point, not a replacement for Yii console.
- Make `ProjectController` generic: remove News terminology, externalize migration paths and required roles into `project/console/config/migration.php`. Preserve setup, target confirmation, MySQL/RBAC connection validation, permissions, placeholder-only key generation, migration sequence, exit codes and failure handling. Maintain the existing order: database and seed migrations; starter-kit RBAC; required-role validation; project RBAC.
- Keep `ProjectDummyController` project-specific and optional. Preserve all Yii2 News datasets, data paths under `common/migrations/project/dummy/`, dev/test restriction, database confirmation, transaction, mutex and file cleanup. Register only when the target project explicitly enables its compatible implementation; copying `project/` alone must not enable incompatible dummy operations in another project. Preserve current News routes in this repository.
- Handle missing Yii Gii/development dependencies safely on production installations (`composer install --no-dev`). Setup and migration must remain usable. Generator registration or invocation must provide safe, clear behavior when unavailable.
- Inspect `console/yii`, `tests/bin/yii`, `common/config/bootstrap.php`, `common/config/console.php`, `composer.json`, starter-kit controllers, test configuration and other references. Prefer no modifications to these files unless necessary; document unavoidable overrides.

### 2.3 Standalone Configuration CLI

```bash
php project/configure.php
php project/configure.php --dry-run
php project/configure.php --check
```

- Use native PHP CLI without requiring Yii, Composer, `.env`, database, Bash or additional packages to install integration. Resolve paths relative to the script/repository, not a hardcoded repository name or current working directory.
- Default mode installs or updates only the managed integration in `console/config/bootstrap.php` and `console/config/console.php`.
- Preserve unrelated settings, comments and upstream changes. Recognize the existing Yii2 News integration and supported pristine starter-kit structure. Do not blindly replace entire files, append duplicate integrations or silently overwrite unfamiliar modifications. Fail clearly on conflicts or unsupported structures.
- Validate all planned changes before writing; use safe replacement, preserve permissions and avoid partial configuration on failure. Report CREATE/UPDATE/SKIP or actionable errors. Repeated execution with unchanged inputs must produce no file changes.
- `--dry-run` previews proposed changes without writing files; `--check` performs read-only verification and returns non-zero for missing, conflicting or outdated required integration/foundation. Invalid options return non-zero.
- `--check` reads the active generator persistence configuration and checks its required foundation files, including configured base classes and behaviors. Do not duplicate the foundation list in the installer. Resolve aliases safely without booting the application; distinguish file presence from runtime compatibility. Report missing foundation with actionable guidance; do not install or overwrite it automatically.
- Ensure the check supports inactive persistence contracts and distinguishes optional components from required configuration. Missing Gii in an intentional production install is not a production configuration failure.
- Never invoke MVC generation, migrations, dummy seeds, dependency installation, asset builds or deployment from the configuration CLI. Never modify `.env`, Composer files, database, security keys, migration files, `common/base/`, `common/behaviors/` or application MVC files under `common/`, `backend/`, `frontend/` or other applications.
- Changes to project-owned controllers and configuration take effect directly through the integration, without copying controllers or rerunning the installer. Rerun the installer when integration needs installation or repair.

### 2.4 Taskctl

Add equivalent tasks to both `project/taskctl.local.yaml` and `project/taskctl.hosting.yaml`:

```yaml
project:configure:
  command: php project/configure.php
project:check:
  command: php project/configure.php --check
```

Taskctl remains a wrapper. Preserve existing setup, migration, local Apache and hosting deployment responsibilities. Do not introduce local-only operations into hosting tasks.

### 2.5 Documentation

Update documentation only after the corresponding behavior is implemented.

- `project/README.md`: concise English, command-oriented instructions. Cover configuration, verification, optional preview, fresh local/hosting installation, existing local/hosting updates and reuse in other projects. Include configuration before the first dependent console command. Keep existing prerequisites, environment preparation (`make env`), dependency/build, deployment and safety instructions that remain relevant. Clearly separate Taskctl and direct CLI alternatives with “Or”; do not require both. Replace manual generator registration instructions with the configuration command. Explain target-specific configuration and optional dummy implementation when reusing the toolkit. Distinguish integration from migration and foundation provisioning.
- `project/console.md`: update the command table and usage notes for the three configuration CLI modes, Taskctl wrappers, foundation checks, optional dummy data, generator development dependencies and existing Yii routes. Distinguish standalone PHP CLI syntax from `php console/yii <route>`; preserve actual setup, migration, dummy and generator commands and documented migration order/history.
- `project/modules/generator/README.md`: update integration instructions, persistence filename and foundation requirements; retain actual generation commands and protection rules.
- Update applicable starter-kit override documentation and other stale references. Do not duplicate instructions unnecessarily.

## 3. Implementation Checklist

- [ ] Audit generator implementation, templates, tests, documentation and references; identify domain-specific assumptions and integration dependencies.
- [ ] Generalize generator where needed and correct persistence configuration filename.
- [ ] Relocate project console controllers and centralize explicit registrations and migration configuration.
- [ ] Preserve optional dummy data behavior and production compatibility without development dependencies.
- [ ] Implement standalone configuration CLI with safe updates, preview and read-only checks.
- [ ] Integrate both Taskctl configurations.
- [ ] Update `project/README.md`, `project/console.md`, generator README and applicable override/reference documentation.
- [ ] Prepare focused verification commands and record actual maintainer results separately.

## 4. Acceptance Criteria

- [ ] Reusable generator code contains no Yii2 News-specific names or domain assumptions; permitted defaults remain in generator configuration.
- [ ] Compatible starter-kit project can install console integration with one PHP command, without manually editing console files.
- [ ] Existing Yii2 News console routes, setup/migration order, migration history and dummy behavior are preserved.
- [ ] Project controllers are not duplicated; project configuration changes are consumed directly.
- [ ] Repeated configuration produces no changes after the first successful run; dry-run and check produce no writes.
- [ ] Existing unrelated console configuration is preserved; unexpected conflicts fail safely.
- [ ] Foundation checks reflect active configuration and report missing files without overwriting any file.
- [ ] Existing MVC, persistence foundation, migration files, `.env` and database remain unchanged by all configuration modes.
- [ ] Generator dry-run and routine regeneration preserve application-owned files; no generator is run implicitly.
- [ ] Setup/migration routes remain available without Composer development dependencies; optional dummy and generator components do not break unrelated routes.
- [ ] Test console uses the same integration while retaining test database isolation.
- [ ] Both Taskctl wrappers and direct CLI usage are documented accurately and concisely.

## 5. Verification

Agent: perform source inspection and prepare focused tests and commands. Do not execute application commands, PHP lint, tests, migrations, generators, installation or deployment; follow repository execution policy. Maintainer performs runtime verification.

Verify on the existing News checkout and a disposable compatible starter-kit checkout: first configuration, repeated configuration, dry-run, check, missing foundation, conflicting integration, optional dummy absence, production without Gii and project reuse with a different table configuration/prefix. Verify file diffs or hashes show no changes to existing MVC or other protected paths. Verify console route discovery and generator dry-run against a prepared development/test database. Verify migration behavior only on a suitable disposable database; do not run dummy seeds on production. Provide exact commands based on the implemented behavior.

## 6. Progress

- Design: agreed during discussion.
- Implementation: pending.
- Runtime verification: not executed; pending maintainer results.
- No database or business-rule changes authorized. Work on `dev` only; preserve unrelated changes. Do not commit or push.
