# Execute Stage 04 — Model Generation

**Role: WHAT TO DO NEXT.**

Execute Stage 04 according to [04-model-generation.md](04-model-generation.md).

The implementation plan is authoritative for requirements, scope, acceptance criteria, and progress.

## 1. Read instructions and prerequisites

Read and follow:

- `/.agents/project.md` and its required references.
- `/todo/README.md`.
- `/todo/starter-kit-migration.md`.
- `/todo/01-project-foundation.md`.
- `/todo/02-database-migration.md`.
- `/todo/03-console-integration.md`.
- `/todo/04-model-generation.md`.
- `/console/modules/generator/README.md`.

Work exclusively on the `dev` branch.

Stages 02 and 03 are complete by maintainer direction. Do not reopen these stages merely because representative legacy database verification remains deferred.

Follow the execution and verification policy in project.md.

Perform necessary source-code and repository inspection directly. Do not delegate routine Git checks to the maintainer.

## 2. Inspect the existing implementation

Inspect the current `dev` implementation and relevant legacy models in `main`.

Review:

```text
console/config/
console/modules/generator/
common/base/
common/behaviors/
common/models/
common/migrations/project/
```

Identify:

- Generator registration requirements.
- Existing generator configuration capabilities.
- Namespace and file path resolution.
- Model and query templates.
- Persistence contract.
- Foreign-key and relation resolution.
- File ownership and overwrite protection.
- Existing model generation commands.

Reuse existing mechanisms before introducing new configuration settings or generator extensions.

Record relevant findings in the Stage 04 implementation plan.

## 3. Implement the approved model namespace

The maintainer has approved the following namespace structure:

| Component | Namespace |
| --- | --- |
| Original starter-kit models | `common\models` |
| Project extended models | `common\models\project` |
| Project generated base models | `common\models\project\base` |
| Project query classes | `common\models\project\query` |
| Backend search models | `backend\models\search` |
| Backend controllers | `backend\controllers` |

Preserve original starter-kit models in their original locations.

Use the existing `modelNamespace` configuration setting under:

`console/modules/generator/config/`

The effective Yii2 News configuration must use:

```php
'modelNamespace' => 'common\\models\\project',
```

Ensure that the configured namespace consistently determines model namespaces, base models, query classes, file paths, class references, relations, validation rules, and PHPDoc.

Review its impact on future search and CRUD generation.

The generator must remain compatible with:

```php
'modelNamespace' => 'common\\models',
```

and other valid configured namespaces.

Do not hardcode the Yii2 News namespace into generic generator classes or templates.

The namespace decision is already approved. Do not request approval for the same decision again.

## 4. Prepare generator configuration and registration

Register the existing generator in the console application using the smallest practical change.

Preserve existing starter-kit console commands and Stage 03 ProjectController functionality.

Configure the generator according to the Stage 04 plan:

- Project model namespace.
- Target project tables.
- Infrastructure exclusions.
- Additional relation models.
- Cross-namespace model mappings, if required.
- Model groups, if useful.
- Existing persistence contract.

Prefer keeping project-specific values separate from generic generator implementation.

Reuse existing configuration capabilities.

Implement only necessary generic namespace-resolution or relation-resolution improvements.

Do not create a separate generator for Yii2 News.

Do not introduce unnecessary configuration loaders, service layers, or architectural abstractions.

Obtain maintainer approval only when a necessary change exceeds the approved implementation scope.

## 5. Configure cross-namespace relations

Inspect how the generator resolves related model classes.

Ensure project models can reference other project models and existing starter-kit models.

For example:

```text
common\models\project\Article
common\models\project\ArticleCategory
common\models\project\Author
common\models\User
```

Reuse the original User model.

Do not generate a duplicate project User model.

If existing configuration is insufficient, implement a generic model-mapping mechanism.

A possible configuration is:

```php
'relationModelMap' => [
    'User' => \common\models\User::class,
],
```

This is an illustrative configuration, not a mandatory setting name.

Use a consistent resolution mechanism for generated relations, foreign-key validators, PHPDoc, dependency checks, and future CRUD references.

Do not hardcode project-specific model mappings into generic generator classes.

## 6. Confirm target tables and persistence

Use the project table inventory defined in the Stage 04 plan.

Confirm the actual schema, primary keys, foreign keys, persistence classification, and model generation dependencies.

Include the modified article-related tables and other approved Yii2 News domain tables.

Keep unaffected starter-kit and infrastructure tables excluded.

Use the database resulting from all approved project migrations, including:

`common/migrations/project/db/m261222_120000_normalize_news_persistence.php`

Preserve the existing persistence contract.

Preserve ordinary persistence for applicable tables, including the composite-key `article_tag` table and `widget_image`.

Do not modify database structures, migration files, or the persistence contract.

If an incompatibility is discovered, report its exact cause before proposing any additional change.

## 7. Audit legacy model responsibilities

Inspect the legacy models in `main`, including base models, extended models, query classes, and relevant behaviors.

Classify their responsibilities according to the Stage 04 plan.

Identify custom rules, constants, relations, methods, behaviors, query scopes, audit semantics, soft deletion, optimistic locking, uploads, publication logic, and tag synchronization.

Record the intended destination of existing application-specific behavior.

Do not lose custom logic embedded in legacy base models.

Preserve this inventory for Stage 05.

Do not implement full domain behavior during Stage 04.

## 8. Request generator preflight and preview

The maintainer executes all console and generator commands.

After completing the required generator preparation, provide concise commands for generator availability and eligible table discovery.

Use actual supported commands, such as:

```bash
php console/yii generator/base
php console/yii generator/model-list
```

Use the prepared development database or the appropriate test console entry point.

Prepare targeted generation previews using the approved table selection or model groups.

Use `--dry-run` and `--show-code` where appropriate.

For example:

```bash
php console/yii generator/model article --dry-run --show-code
```

Select related models together or in dependency order when required by the generator.

Do not use unrestricted generation that may affect unrelated tables.

Wait for the maintainer to report execution results.

## 9. Review generation previews

Review the reported preview and relevant generator implementation.

Confirm:

- Correct project namespaces and file paths.
- Correct base model and query inheritance.
- Appropriate persistence classification.
- Correct project and starter-kit model relations.
- Correct foreign-key validation rules.
- Composite primary-key handling.
- Table-prefix compatibility.
- Existing application-owned file protection.
- Preservation of original starter-kit models.

Resolve any relevant generator or configuration issues within the approved scope.

Do not request repeated previews unless a correction requires them.

## 10. Request model generation

After reviewing satisfactory previews, provide the exact generation commands for the maintainer.

Use the same approved tables or model groups.

Preserve the generator's interactive write confirmation.

Generate only:

- Project base models.
- Missing project extended models.
- Missing project query classes.

Do not use `--force`.

Do not overwrite original starter-kit models or existing application-owned files.

Do not generate search models, controllers, views, or CRUD resources.

Wait for the maintainer to report generation results.

## 11. Inspect generated models

Inspect generated files directly.

Verify their namespaces, file paths, inheritance, table names, attributes, validation rules, relations, primary keys, and ownership markers.

Confirm that original starter-kit models remain preserved.

Do not manually modify generated base models.

If generated schema-owned code is incorrect, correct the approved generator configuration or generic generation mechanism and request regeneration.

Do not activate incomplete project models in existing backend, frontend, or API workflows.

Record remaining application-owned responsibilities for Stage 05.

## 12. Request focused verification

Provide the relevant manual verification commands for:

- PHP syntax checks.
- Model and relation compatibility.
- Configurable namespace behavior.
- Persistence contract compatibility.
- Application-owned file protection.
- Repeated generation dry-run.

Keep verification proportional to the Stage 04 scope.

Do not include routine Git checks in maintainer verification scripts.

Do not execute console commands, generator commands, PHP lint, or automated tests.

Analyze the maintainer's reported results and apply focused corrections where necessary.

Do not report unexecuted checks as successful.

## 13. Update documentation and implementation progress

Update:

- `/todo/04-model-generation.md`.
- `/todo/starter-kit-migration.md`.
- `/docs/project/console.md`, where applicable.
- Existing starter-kit baseline and override documentation, where applicable.

Record:

- Effective generator configuration.
- Implemented configurable namespace support.
- Cross-namespace relation configuration.
- Generated model inventory.
- Preserved starter-kit models.
- Actual upstream modifications.
- Legacy behavior inventory.
- Actual verification results.
- Pending checks and blockers.

Document implemented behavior only.

Keep project documentation concise.

Do not create unnecessary documentation files.

## 14. Complete Stage 04

Confirm the acceptance criteria defined in the Stage 04 plan.

Provide a concise implementation report and an actionable Stage 05 handover inventory.

Distinguish completed source-code implementation from pending runtime verification.

Preserve all remaining domain responsibilities for Stage 05.

Do not commit or push changes.

Do not modify `main`.

Do not execute Stage 05.

**Stop after completing and reporting Stage 04.**
