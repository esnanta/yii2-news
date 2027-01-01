# Console code generator

The generator scaffolds Yii2 MVC from database schema, technical settings, and the configured persistence contract. Implement resource-specific validation, workflows, and CRUD restrictions in application-owned code.

## Setup

1. Install Composer development dependencies, including Yii2 Gii.
2. Run `php project/configure.php` and `php project/configure.php --check` from the repository root.
3. Review [generator settings](config/generator.php). Configure namespaces, the view root, logical table names, and any `relationModelMap` entries. Set the table prefix in the application's database connection.

[project-persistence.php](config/project-persistence.php) defines shared audit,
UUID, soft deletion, and `verlock` requirements. For native Yii ActiveRecord,
omit `persistenceContract` and `plainControllerClass` to use Yii's default
controller. Provision the active contract's base classes and behaviors in the
target project. The standalone check verifies file presence. If you use custom
application aliases, set those Yii aliases at runtime and map the same names
(without `@`) to repository-relative directories in `foundationAliases` for
the standalone check.

## Commands

Run these from the repository root. Use `php console/yii help generator/<command>` for command help.

| Command | Purpose |
| --- | --- |
| `generator/model-list` | List eligible tables. |
| `generator/base` | Check the configured foundation files. |
| `generator/model TABLE`, `generator/search TABLE` | Scaffold models and queries, or create a missing search model. |
| `generator/model-all`, `generator/search-all` | Scaffold all eligible tables. |
| `generator/model-group GROUP`, `generator/search-group GROUP` | Use an optional `modelGroups` entry. Use `--tables` to narrow the group. |
| `generator/crud TABLE` | Scaffold CRUD for a reviewed ActiveRecord model. |
| `generator/crud-master` | Scaffold CRUD for eligible tables in the `master` model group that use the configured persistence contract. |
| `generator/crud-transaction` | Scaffold CRUD for eligible tables in the `transaction` model group that use the configured persistence contract. |

Batch commands accept `--tables=A,B` to narrow selection. Without `--tables`, model-all and search-all use discovered eligible tables, while group commands and CRUD master/transaction commands use their configured `modelGroups` entry. Explicit table selections must belong to the selected group. All selections honor `excludedTables`. Master and transaction CRUD batches also require the configured persistence contract. Automatic CRUD batches report and skip tables without an ActiveRecord model. Naming such a table in `--tables` reports a dependency error. Generate and review the ActiveRecord models before scaffolding their CRUD.

With `--force`, omitting `--tables` can overwrite changed MVC targets across the full batch. Review the dry run before confirming writes.

CRUD field selection uses schema columns and the existing technical exclusions. Forms use safe model attributes and omit auto-increment columns. The expected version is submitted as a hidden input on updates.

## Form layout and hints

When Bootstrap 4 ActiveForm is available, generated Create and Update forms use a single vertical column. Advanced Search uses left-aligned label columns and right-hand input columns from the `sm` breakpoint, with stacked fields on smaller screens. Each date range groups its From and To inputs and gives each input its own label.

Targets without the Bootstrap 4 extension use Yii's core ActiveForm. Set `'crudBootstrap4' => false` in the generator config to select core ActiveForm explicitly. The `crudFormClass` option still sets the Create/Update form's CSS class.

Visible Create/Update fields use a resource hint override first, then the schema column comment. Whitespace is trimmed. Set an override to `null` or `''` to suppress a comment. Review column comments for user-facing suitability before scaffolding. Hints are translated in the `backend` category and displayed as plain text.

```php
'crudResources' => [
    'office' => [
        'fieldHints' => [
            'phone_number' => 'Include the area code.',
            'unique_id' => null,
        ],
    ],
],
```

## Preview and generate

```bash
php console/yii generator/model-list
php console/yii generator/model article --dry-run --show-code
php console/yii generator/crud article --dry-run --show-code
```

Preview with `--dry-run` and add `--show-code` to inspect the PHP. Review the file operations, model rules and relations, and any base-model replacement before rerunning the command without the preview flags. Writes require an interactive terminal and separate confirmation for each changed group. Generate and review referenced ordinary models first or select them together in a model batch.

Use `--force` with model and search commands (including batch and group variants) or with `crud`, `crud-master`, and `crud-transaction` to replace changed MVC targets. Review the proposed overwrites first.

```bash
php console/yii generator/model article --force --dry-run --show-code
php console/yii generator/crud-master --tables=tag --force --dry-run
```

The dry run reports each target without writing any target files or directories. The same plan is shown before interactive confirmation.

| Ownership | Files | Missing, either mode | Existing, default | Existing, force |
| --- | --- | --- | --- | --- |
| Schema-owned | Base model | `CREATE` | `UPDATE` if the content changes and the existing file has the generated schema marker. Identical files, unmarked files, and files marked `@generator-preserve` show `SKIP`. | Same as default. |
| Application-owned | Extended model, query, search model, controller, and view | `CREATE` | `SKIP` | `OVERWRITE` if content differs. Identical content shows `SKIP`. |

The generator plans each target independently. For example, it can create a missing update view and search partial alongside an existing custom form. Check reported dependency errors and review compatibility messages before confirming a partial scaffold. By default, existing application-owned files are preserved byte for byte. With `--force`, the plan warns that overwriting discards customizations. Writes still require a terminal and interactive confirmation for each changed group. Cancelling any confirmation leaves all targets untouched. The legacy `--overwrite` and `--overwrite-views` flags are rejected.

Force mode replaces only the listed MVC targets using the same templates as default generation. This is a file overwrite operation. Files outside the plan, including extra views, remain in place. Foundation and search support files retain their existing protection. The generator does not perform application reset or database updates.

## Customize the scaffold

The index activates up to five data columns in schema order. Customize application-owned files for resource-specific layouts and workflows. Ordinary CRUD supports integer and text primary keys, including composite keys. The generated update action keeps keys immutable. Use `crudResources` to configure permission prefixes, relation widgets with explicit permissions, excluded fields, and the technical delete-scaffolding option. Exclude binary or JSON fields from CRUD or handle them in application code. Review authorization before use. The generator does not grant permissions or implement master-detail workflows.
