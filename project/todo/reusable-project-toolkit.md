# Reusable Project Toolkit and Console Integration

**Status:** Implemented on `dev`. Maintainer runtime verification pending.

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
│       └── DummyController.php
├── modules/generator/
├── taskctl.local.yaml
├── taskctl.hosting.yaml
├── README.md
└── console.md
```

- Move project controllers from `console/controllers/` into `project/console/controllers/`; update namespaces and all references. Remove obsolete originals as an explicit one-time refactoring, not during routine configuration.
- Register project-specific controllers explicitly in `project/console/config/console.php` using native Yii2 `controllerMap`. Preserve `project`, `dummy` and `generator` routes when applicable. Do not auto-discover controllers or duplicate implementations.
- Keep `console/config/bootstrap.php` and `console/config/console.php` as minimal integration points. Load project bootstrap and merge project configuration without discarding upstream or unrelated settings. Preserve existing command-bus, message, migrate and rbac-migrate mappings.
- Retain native Yii2 controllers for operations requiring application context. PHP CLI is the standalone configuration entry point, not a replacement for Yii console.
- Make `ProjectController` generic: remove News terminology, externalize migration paths and required roles into `project/console/config/migration.php`. Preserve setup, target confirmation, MySQL/RBAC connection validation, permissions, placeholder-only key generation, migration sequence, exit codes and failure handling. Maintain the existing order: database and seed migrations; starter-kit RBAC; required-role validation; project RBAC.
- Keep `DummyController` project-specific and optional. Preserve all Yii2 News datasets, data paths under `common/migrations/project/dummy/`, dev/test restriction, database confirmation, transaction, mutex and file cleanup. Register the controller as `dummy` only in dev/test when the class exists. When reusing the toolkit, remove or replace the News-specific controller before use. Validate models, tables, datasets and required assets before seeding; do not add a separate opt-in file. Preserve existing seed identities and file paths.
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

- [x] Audit generator implementation, templates, tests, documentation and references; identify domain-specific assumptions and integration dependencies.
- [x] Generalize generator where needed and correct persistence configuration filename.
- [x] Relocate project console controllers and centralize explicit registrations and migration configuration.
- [x] Preserve optional dummy data behavior and production compatibility without development dependencies.
- [x] Implement standalone configuration CLI with safe updates, preview and read-only checks.
- [x] Integrate both Taskctl configurations.
- [x] Update `project/README.md`, `project/console.md`, generator README and applicable override/reference documentation.
- [x] Prepare focused verification commands and record runtime verification as pending.

## 4. Acceptance Criteria

- [x] Reusable generator code contains no Yii2 News-specific names or domain assumptions; permitted defaults remain in generator configuration.
- [ ] Compatible starter-kit project can install console integration with one PHP command, without manually editing console files.
- [ ] Existing setup and generator routes, migration order/history and dummy behavior are preserved; the dummy route is renamed to `dummy`.
- [x] Project controllers are not duplicated; project configuration changes are consumed directly.
- [ ] Repeated configuration produces no changes after the first successful run; dry-run and check produce no writes.
- [ ] Existing unrelated console configuration is preserved; unexpected conflicts fail safely.
- [ ] Foundation checks reflect active configuration and report missing files without overwriting any file.
- [ ] Existing MVC, persistence foundation, migration files, `.env` and database remain unchanged by all configuration modes.
- [ ] Generator dry-run and routine regeneration preserve application-owned files; no generator is run implicitly.
- [ ] Setup/migration routes remain available without Composer development dependencies; optional dummy and generator components do not break unrelated routes.
- [ ] Test console uses the same integration while retaining test database isolation.
- [x] Both Taskctl wrappers and direct CLI usage are documented accurately and concisely.

## 5. Verification

Agent: perform source inspection and prepare focused tests and commands. Do not execute application commands, PHP lint, tests, migrations, generators, installation or deployment; follow repository execution policy. Maintainer performs runtime verification.

### Existing News checkout

From the repository root, with Composer development dependencies installed and
a prepared disposable test database in `TEST_DB_*`:

```bash
php project/configure.php --dry-run
php project/configure.php --check
php project/configure.php
php tests/bin/yii help project/setup
php tests/bin/yii help project/migrate
php tests/bin/yii help dummy
php tests/bin/yii generator/base --dry-run
php tests/bin/yii generator/model-list
php tests/bin/yii generator/model article --dry-run
php tests/bin/yii generator/crud article --dry-run
vendor/bin/codecept run -c tests/common unit ProjectDummyTest
```

The three configuration commands should report `SKIP` for both hooks. To verify
the protected files across those three configuration commands, hash them before
and compare after:

```bash
snapshot=$(mktemp)
find common backend frontend api storage -type f -print0 | sort -z | xargs -0 -r sha256sum > "$snapshot"
sha256sum .env composer.json composer.lock >> "$snapshot"
php project/configure.php --dry-run
php project/configure.php --check
php project/configure.php
sha256sum --quiet -c "$snapshot"
```

The test console should expose all three project routes and use the test database.
Review the generator preview for file ownership and confirm that it leaves MVC
files untouched. The dummy test requires the prepared News schema and seeds.

For migration verification, point `TEST_DB_*` at a separate, empty disposable
MySQL database first. Confirm the target when prompted. Setup prepares files and
may replace key placeholders, so run it in a disposable checkout.

```bash
php tests/bin/yii project/setup
php tests/bin/yii project/migrate
```

Verify that the second invocation reports no pending migrations and check both
existing history tables against a prepared comparison database if validating a
legacy upgrade.

### Disposable installer fixture

From the News repository root, create a temporary fixture with the original
Starter Kit console configs. The copies of those configs come from the
repository's starter-kit import. The fixture requires only PHP.

```bash
news_root=$PWD
fixture=$(mktemp -d)
mkdir -p "$fixture/console/config"
cp -R project "$fixture/project"
git show 7bb83915:console/config/bootstrap.php > "$fixture/console/config/bootstrap.php"
git show 7bb83915:console/config/console.php > "$fixture/console/config/console.php"
printf '\n// Retain this unrelated bootstrap comment.\n' >> "$fixture/console/config/bootstrap.php"
cp "$fixture/console/config/bootstrap.php" "$fixture/bootstrap.original"
cp "$fixture/console/config/console.php" "$fixture/console.original"
cd "$fixture"

php project/configure.php --dry-run
php project/configure.php --check
cmp bootstrap.original console/config/bootstrap.php
cmp console.original console/config/console.php

php project/configure.php
cp console/config/bootstrap.php bootstrap.installed
cp console/config/console.php console.installed
php project/configure.php
php project/configure.php --dry-run
php project/configure.php --check
cmp bootstrap.installed console/config/bootstrap.php
cmp console.installed console/config/console.php
diff -u bootstrap.original bootstrap.installed
diff -u console.original console.installed

cp bootstrap.original console/config/bootstrap.php
sed "/'controllerMap' => \[/a\        'project' => stdClass::class," console.original > console/config/console.php
cp console/config/console.php console.conflict
php project/configure.php
cmp bootstrap.original console/config/bootstrap.php
cmp console.conflict console/config/console.php
php project/configure.php --invalid
```

Repeat the fixture with both console files from the pre-toolkit News revision to
verify conversion of the legacy hooks:

```bash
git -C "$news_root" show 9a47a369:console/config/bootstrap.php > "$fixture/console/config/bootstrap.php"
git -C "$news_root" show 9a47a369:console/config/console.php > "$fixture/console/config/console.php"
php "$fixture/project/configure.php" --dry-run
php "$fixture/project/configure.php"
php "$fixture/project/configure.php"
```

The first two commands invoking PHP should report updates for both hooks.
The last command should skip both files.

Expect the initial preview to report two updates, the first check to fail for
missing hooks and foundation, and the second install and preview to report
`SKIP`. The second check should still fail for missing foundation. The diffs
should show one added hook per file. The conflicting integration and invalid
option should fail without changing either console file.

### Reuse and production

Copy the toolkit into a separate compatible checkout with a prepared disposable
Starter Kit database using `DB_TABLE_PREFIX=t_`. Remove `project/console/controllers/DummyController.php` if the target has no compatible sample implementation. In `project/modules/generator/config/generator.php`, remove
`persistenceContract` and `plainControllerClass`, set `includedTables` to
`['user_profile']`, set `excludedTables` to `[]`, and set `modelGroups` to
`[]`. Adapt the migration paths to the target checkout before applying any migrations.

```bash
php project/configure.php
php project/configure.php --check
php console/yii help dummy
php console/yii generator/model-list
php console/yii generator/model user_profile --dry-run --show-code
```

Expect an inactive foundation check, an unknown dummy route, discovery under the
logical name `user_profile`, and generated PHP that uses Yii's table prefix
placeholder. For a production-dependencies check, use a disposable News checkout
configured with `YII_ENV=prod`.

```bash
composer install --no-dev --prefer-dist --optimize-autoloader
php project/configure.php --check
php console/yii help project/setup
php console/yii help project/migrate
php console/yii generator/model-list
```

The configuration check and route help should succeed. The generation command
should return nonzero with a message about installing the Composer development
dependencies.

## 6. Progress

- Source implementation is complete. The generator audit found stale template
  namespaces and a News-specific comment in an unused foundation template.
  Table prefix resolution and file ownership already used the configured
  connection and generator policy.
- The original implementation used a separate dummy opt-in file; the approved revision removes it and centralizes conditional registration.
  Both console entry points already consume the shared hooks. The test config
  continues to supply its own database credentials.
- Initial source review confirmed the controller relocation and unchanged persistence contract. `git diff --check` passed.
- Maintainer verification passed PHP lint for the installer, both console hooks,
  and the project console configuration and controllers. The installer preview
  and check reported `SKIP` for both hooks, the active foundation files were
  present, and the hook checksums were unchanged.
- The maintainer confirmed Yii test-console help for `project/setup`,
  `project/migrate`, and the former `project-dummy/index` route (before the approved rename). The `generator/base --dry-run`
  check reported all six foundation files unchanged. `generator/model-list`
  failed during table discovery, so the model and CRUD previews remain pending.
  A direct PDO check returned MySQL error 1049 (unknown database). Point
  `TEST_DB_DSN` at an existing, prepared News test database before retrying.
- First install, conflict and reuse checks, production dependency verification,
  and database-backed verification remain pending.

- Approved dummy revision: rename to `DummyController`, register `dummy` in dev/test only, remove the external opt-in file, and check domain prerequisites before seeding. Existing seed identifiers remain unchanged. Source changes prepared; runtime verification of the revised route and preflight is pending.
