# Model Generation

**Role: WHAT TO IMPLEMENT.**

Status: complete.

Master plan: [Starter Kit Migration](starter-kit-migration.md).

Dependencies: Stage 02 and Stage 03.

## 1. Objective

Prepare the Yii2 News model structure using the existing Yii2 Starter Kit console generator.

Reorganize project-specific model files under `common\models\project` while preserving original starter-kit models under `common\models`.

This work is part of structural refactoring. Preserve the existing Yii2 News database, domain relationships, business rules, and application workflows.

Use the database schema resulting from the approved project migrations as the source of truth for model generation.

Keep the generator generic, configurable, reusable, and compatible with other Yii2 Starter Kit projects.

This stage prepares the model foundation. Full domain behavior integration belongs to Stage 05.

## 2. References and prerequisites

Read and follow:

- [Project instructions](../.agents/project.md).
- [TODO workflow](README.md).
- [Starter Kit Migration](starter-kit-migration.md).
- [Stage 01 — Project Foundation](01-project-foundation.md).
- [Stage 02 — Database Migration](02-database-migration.md).
- [Stage 03 — Console Integration](03-console-integration.md).
- [Console Generator Documentation](../console/modules/generator/README.md).

Stages 02 and 03 are complete by maintainer direction.

Representative legacy database upgrade verification remains deferred and does not prevent Stage 04 implementation.

Use a prepared development database after applying all approved project migrations, including:

`common/migrations/project/db/m261222_120000_normalize_news_persistence.php`

No additional database changes are authorized by this stage.

## 3. Requirements and scope

### 3.1. Generator inspection and registration

Inspect the existing generator implementation under:

`console/modules/generator/`

Review:

- Module registration.
- Generator configuration.
- Model and query templates.
- Persistence contract.
- Class and namespace resolution.
- Relation discovery.
- File path resolution.
- File ownership.
- Overwrite protection.
- Existing generation commands.

Register the generator in the console application using the smallest practical integration change.

Preserve unrelated console configuration and the Stage 03 implementation.

Do not modify ProjectController or existing migration orchestration unless separately approved.

Keep the generator compatible with its original starter-kit usage.

### 3.2. Approved model namespace

The maintainer has approved:

`common\models\project`

as the namespace for Yii2 News project-specific models.

Use the following namespace structure:

| Component | Namespace |
| --- | --- |
| Original starter-kit models | `common\models` |
| Project extended models | `common\models\project` |
| Project generated base models | `common\models\project\base` |
| Project query classes | `common\models\project\query` |
| Backend search models | `backend\models\search` |
| Backend controllers | `backend\controllers` |

Preserve original starter-kit models in their original locations.

Do not replace original starter-kit Article, ArticleCategory, ArticleAttachment, User, Page, or other unaffected models with project-specific implementations.

The namespace decision is approved and does not require additional maintainer approval.

### 3.3. Target model directory structure

The expected model structure is:

```text
common/models/
├── Article.php
├── ArticleCategory.php
├── ArticleAttachment.php
├── User.php
├── UserProfile.php
├── Page.php
├── ...
│
└── project/
    ├── Article.php
    ├── ArticleCategory.php
    ├── ArticleAttachment.php
    ├── ArticleTag.php
    ├── Author.php
    ├── AuthorSocialAccount.php
    ├── Document.php
    ├── DocumentCategory.php
    ├── JobTitle.php
    ├── Office.php
    ├── OfficeSocialAccount.php
    ├── SocialPlatform.php
    ├── Staff.php
    ├── StaffSocialAccount.php
    ├── Tag.php
    ├── WidgetImage.php
    ├── base/
    └── query/
```

Confirm the actual generated class names against the existing database schema and generator naming conventions.

Project models will become the canonical models for Yii2 News domain workflows during subsequent integration stages.

Do not activate incomplete project models in existing application workflows.

Do not enable incompatible duplicate write paths to the same database tables.

### 3.4. Configurable generator namespace

The generator must support configurable model namespaces through its configuration under:

`console/modules/generator/config/`

Use the existing `modelNamespace` configuration setting.

The effective Yii2 News configuration must use:

```php
'modelNamespace' => 'common\\models\\project',
```

Retain the following generic configuration capability:

```php
'modelNamespace' => 'common\\models',
```

Other valid namespaces must also be supported without requiring changes to generator implementation classes.

The configured model namespace must consistently determine:

- Extended model namespaces.
- Generated base model namespaces.
- Query namespaces.
- File paths.
- Class references.
- Model inheritance.
- Foreign-key model resolution.
- Generated relations.
- Generated validation rules.
- Generated PHPDoc.
- Search model references.
- CRUD model references.

Do not hardcode `common\models\project` into generator classes or templates.

Do not create a separate Yii2 News generator implementation.

Any necessary generator enhancement must be generic, configurable, minimal, and backward-compatible.

### 3.5. Generator configuration organization

Inspect the existing configuration mechanism in:

```text
console/modules/generator/
├── Module.php
└── config/
    ├── generator.php
    └── project-persistance.php
```

Keep generator settings centralized within the generator configuration mechanism.

Prefer separating project-specific configuration values from generic defaults where this can be achieved without unnecessary complexity.

Reuse existing configuration mechanisms before introducing new configuration files or loaders.

Configure only the settings required by Yii2 News, including:

- Model namespace.
- Eligible project tables.
- Excluded infrastructure tables.
- Additional relation models.
- Explicit cross-namespace model mappings, if necessary.
- Model groups, if useful.
- Existing persistence contract.

Do not hardcode Yii2 News table names, model names, or namespace assumptions into generic generator classes.

Project-specific table names and mappings belong in configuration.

Keep the persistence contract separate from project-specific model namespace settings.

Document how another project can change the namespace without modifying generator implementation classes.

### 3.6. Project table inventory

Inspect the actual database schema and confirm the following candidate tables.

| Group | Logical table names |
| --- | --- |
| News | article, article_category, article_attachment, article_tag, tag |
| Authors | author, author_social_account |
| Organization | office, office_social_account, staff, staff_social_account, job_title, social_platform |
| Documents | document, document_category |
| Widgets | widget_image |

These groups describe the project domain and may be used as generator model groups when useful.

Confirm actual tables, primary keys, foreign keys, dependencies, and naming conventions against the prepared database.

Include the modified article-related tables in the project generation scope.

Keep unrelated starter-kit and infrastructure tables excluded.

Reuse original starter-kit models such as User, UserProfile, and Page unless an actual project-specific requirement justifies a separate model.

Do not generate duplicate infrastructure models.

### 3.7. Persistence contract

Use the existing generator persistence contract defined in:

`console/modules/generator/config/project-persistance.php`

Use the original starter-kit persistence foundation, including:

- BaseActiveRecord.
- BaseQuery.
- AuditBehavior.
- UuidBehavior.
- Optimistic locking.
- Soft deletion.

Apply these mechanisms where required by the configured persistence contract and compatible with the existing database.

Preserve ordinary Yii2 persistence for tables that do not require the versioned persistence foundation.

In particular:

- Preserve the composite primary key of `article_tag`.
- Preserve the existing integer timestamp convention of `widget_image`.
- Do not introduce UUID, audit, version, or soft-delete columns into ordinary persistence tables.
- Do not introduce additional database changes.
- Do not weaken the persistence contract.

The approved compatibility migration remains part of the project migration sequence.

If any table remains incompatible after applying the approved migrations, identify the exact incompatibility and report it to the maintainer.

Obtain explicit approval before making additional database changes or changing the persistence contract.

### 3.8. Cross-namespace model relations

Project models must support relations to existing models outside the configured project namespace.

In particular, preserve relations to the original:

`common\models\User`

Do not generate a duplicate project User model merely to satisfy generator relation resolution.

Inspect the existing generator configuration and class-resolution mechanisms.

Reuse existing configuration capabilities where possible.

If explicit model mapping is necessary, introduce a generic configuration-based mechanism.

For example, a possible configuration is:

```php
'relationModelMap' => [
    'User' => \common\models\User::class,
],
```

This setting is illustrative. Confirm whether the existing generator already provides an equivalent capability before introducing a new configuration key.

The relation-resolution mechanism must support:

- Models within the configured model namespace.
- Explicitly mapped models in another namespace.
- Existing starter-kit models.
- Generated relations.
- Foreign-key validation rules.
- Generated PHPDoc.
- Model dependency verification.
- Future search and CRUD generation.

Use one consistent model-resolution mechanism wherever practical.

Do not implement unrelated namespace-specific special cases.

### 3.9. Relation and dependency inventory

Inspect actual foreign keys and legacy model relations.

Verify expected relationships, including where supported by the existing schema:

- Article to ArticleCategory.
- Article to Author.
- Article to ArticleAttachment.
- Article to Tag through ArticleTag.
- Author to AuthorSocialAccount.
- Office to OfficeSocialAccount.
- Staff to Office.
- Staff to JobTitle.
- Staff to StaffSocialAccount.
- Social accounts to SocialPlatform.
- Document to DocumentCategory.
- Project models to the original User model.

Distinguish database-defined foreign-key relations from application-specific relations.

Generate schema-defined relations through the generator.

Preserve custom application-specific relations for integration during Stage 05.

Determine the correct model generation dependency order.

Generate related models together or in dependency order when required by the generator.

Do not invent relationships that are not supported by the database or existing application behavior.

### 3.10. Model file ownership

Maintain a clear distinction between schema-owned and application-owned files.

| Component | Ownership | Responsibility |
| --- | --- | --- |
| Generated base model | Generator | Schema attributes, schema-derived rules, generated relations, persistence inheritance |
| Extended model | Application | Domain validation, constants, custom relations, business behavior |
| Query class | Application | Custom query scopes and application-specific filtering |
| Generator configuration | Project configuration | Namespace, table selection, model mappings |
| Persistence foundation | Starter kit | Audit, UUID, optimistic locking, soft deletion |

Do not manually modify generated base models.

Do not place application-specific business logic in generated files.

Do not remove generated schema markers or overwrite protection.

Preserve application-owned files during routine regeneration.

If a generated file contains incorrect schema-derived behavior, correct the approved generator configuration or generation mechanism and regenerate the file.

### 3.11. Legacy model inventory

Inspect the existing Yii2 News models in `main`, including:

- Base models.
- Extended models.
- Query classes.
- Related behaviors.
- Shared components and services where relevant to model responsibilities.

Identify:

- Custom validation rules.
- Constants and status definitions.
- Custom relations.
- Query scopes.
- Behaviors.
- Model lifecycle methods.
- Upload and attachment handling.
- Article publication behavior.
- Tag synchronization.
- Soft-delete semantics.
- Optimistic-locking behavior.
- Audit and timestamp conventions.
- Mootensai dependencies.
- Other application-specific methods.

Classify existing responsibilities using the following categories:

| Classification | Meaning |
| --- | --- |
| GENERATE | Schema-owned behavior generated from the database |
| PRESERVE | Existing application behavior that must remain unchanged |
| PORT | Application-specific behavior to transfer into project-owned files |
| ADAPT | Existing behavior requiring compatibility adjustments |
| REMOVE | Obsolete implementation replaced by an equivalent mechanism |
| DEFER | Domain integration assigned to Stage 05 |

Record the legacy model inventory in this plan.

Identify the intended destination of custom logic currently embedded in legacy generated base classes.

Do not discard existing business logic merely because it is located in a legacy generated file.

Do not implement full domain behavior during this stage.

### 3.12. Model generation

Generate only the approved Yii2 News project tables.

Use the prepared development database as the source of truth.

Use targeted generation commands or approved model groups.

Review dry-run output before requesting actual generation.

Generate:

- Schema-owned base models.
- Missing project extended models.
- Missing project query classes.

Do not generate:

- Backend search models.
- Backend controllers.
- Backend views.
- CRUD resources.

Do not use unrestricted batch generation that may affect unrelated tables.

Do not use `--force` to overwrite application-owned files.

Do not manually modify generated base models.

Preserve original starter-kit models.

Keep all legacy custom behavior available in `main` and record its intended destination for Stage 05.

### 3.13. Backward compatibility

The generic generator must remain usable with its original namespace configuration:

```php
'modelNamespace' => 'common\\models',
```

The Yii2 News configuration must support:

```php
'modelNamespace' => 'common\\models\\project',
```

Verify that namespace configuration determines generation behavior rather than fixed assumptions in generator classes.

Preserve existing generator commands, ownership rules, and overwrite protection.

Do not introduce breaking configuration requirements for existing starter-kit projects without explicit approval.

Review the impact of any generator enhancement on future search and CRUD generation.

Do not generate search or CRUD files during this stage merely to demonstrate compatibility.

### 3.14. Execution and verification policy

Follow the execution and verification policy in:

`/.agents/project.md`

The agent may inspect and edit source files, inspect Git history, and review generated file differences directly.

The maintainer executes:

- Yii console commands.
- Generator commands.
- PHP lint.
- Automated tests.
- Other application verification commands.

Provide concise commands using the actual generator configuration and supported command syntax.

Use dry-run previews before generation.

Review the maintainer-reported preview before requesting interactive generation.

Preserve the generator's interactive write confirmation.

Do not delegate routine repository inspection or Git verification to the maintainer.

Do not report unexecuted checks as successful.

## 4. Implementation checklist

### 4.1. Generator preparation

- [x] Approve `common\models\project` as the project model namespace.
- [x] Approve configurable model namespaces through the generator configuration.
- [x] Inspect current generator registration.
- [x] Inspect existing generator configuration and templates.
- [x] Inspect relevant model and persistence foundation files.
- [x] Record relevant source references and findings.
- [x] Register the generator with minimal changes.
- [x] Configure the project model namespace.
- [x] Configure the project table selection and exclusions.
- [x] Configure model groups if useful.
- [x] Implement generic namespace support corrections if necessary.
- [x] Configure cross-namespace relation resolution if necessary.
- [x] Preserve original generator file protection in source.

### 4.2. Model inventory

- [x] Confirm project table inventory.
- [x] Confirm persistence classification for each project table.
- [x] Confirm primary keys and foreign keys.
- [x] Confirm model generation dependencies.
- [x] Identify original starter-kit models to be reused.
- [x] Inspect existing Yii2 News models in main.
- [x] Classify legacy model responsibilities.
- [x] Record custom behavior and its intended application-owned destination.
- [x] Identify domain integration responsibilities for Stage 05.

### 4.3. Model generation

- [x] Provide generator foundation validation commands to the maintainer.
- [x] Provide eligible table discovery commands.
- [x] Review reported eligible table results.
- [x] Provide targeted dry-run commands.
- [x] Review previews for the revised master and transaction groups.
- [x] Resolve relevant generator configuration issues.
- [x] Provide interactive generation commands for the revised groups.
- [x] Review generated base models.
- [x] Review generated extended models.
- [x] Review generated query classes.
- [x] Verify model namespaces and file paths.
- [x] Verify project model relations.
- [x] Verify relations to original starter-kit models.
- [x] Verify composite primary-key handling.
- [x] Verify original starter-kit models remain preserved.

### 4.4. Documentation and verification

- [x] Provide focused PHP lint commands.
- [x] Provide focused model and relation verification commands.
- [x] Verify configurable namespace behavior.
- [x] Verify application-owned file protection.
- [x] Verify repeated dry-run behavior.
- [x] Record actual maintainer-reported verification results.
- [x] Document actual generator configuration and usage.
- [x] Document unavoidable upstream modifications.
- [x] Record remaining Stage 05 responsibilities.
- [x] Update the master plan status.

## 5. Acceptance criteria

Stage 04 is complete when the following conditions are satisfied:

### Generator integration

- The generator is registered and accessible through the console application.
- Existing generator commands remain compatible.
- The generator uses configuration-based model namespace resolution.
- The project namespace is not hardcoded into generic generator classes or templates.
- The original `common\models` configuration remains supported.
- The effective Yii2 News configuration uses `common\models\project`.

### Model generation

- All selected project tables are eligible for the appropriate persistence mechanism.
- Generated base models accurately represent the approved database schema.
- Extended models and query classes are created in the configured namespace.
- Generated relations resolve the correct project model classes.
- Relations to existing starter-kit models resolve correctly.
- Composite primary keys and table prefixes are preserved.
- No unrelated starter-kit or infrastructure models are generated.

### Source-code preservation

- Original starter-kit models remain preserved.
- Original persistence foundation files remain preserved.
- Generated schema-owned files are not manually modified.
- Application-owned files are protected during regeneration.
- Legacy business logic has been inventoried.
- Remaining business logic responsibilities are clearly assigned to Stage 05.

### Database and functional compatibility

- No additional database changes are introduced.
- The approved persistence contract remains unchanged.
- Existing domain relationships are preserved.
- No existing backend, frontend, or API workflow is changed.
- No incompatible project model is activated prematurely.

### Verification

- Generation previews have been reviewed.
- Actual generation results have been inspected.
- Relevant PHP syntax checks have passed.
- Relevant model and relation checks have passed.
- A repeated dry-run reports no unintended changes.
- Actual verification results and pending checks are recorded separately.

## 6. Verification plan

Perform verification proportionally to the Stage 04 scope.

The agent performs source inspection and file review directly.

The maintainer executes the relevant application commands.

### 6.1. Generator availability

Verify:

- Generator route registration.
- Generator command availability.
- Foundation file validation.
- Eligible table discovery.

Use actual supported commands, such as:

```bash
php console/yii generator/base
php console/yii generator/model-list
```

Adjust commands to the actual configured console entry point when necessary.

### 6.2. Generation preview

Use targeted dry-run commands with `--show-code`.

Verify:

- Target file locations.
- Configured namespaces.
- Model inheritance.
- Generated relations.
- Model dependencies.
- Generated validation rules.
- Persistence classification.
- Application-owned file protection.

Review the preview before actual generation.

### 6.3. Generated model verification

After generation, inspect:

- Generated base models.
- Extended models.
- Query classes.
- Class names and namespaces.
- Foreign-key model references.
- Table names and prefixes.
- Primary-key definitions.
- Generated file ownership markers.

Provide focused PHP lint commands for the relevant generated and modified PHP files.

### 6.4. Namespace compatibility

Verify that the generator supports the configured project namespace.

Review compatibility with the original generic model namespace.

Use focused verification or isolated previews where appropriate.

Do not overwrite original starter-kit models merely to test backward compatibility.

### 6.5. Regeneration verification

Repeat the reviewed generation preview after successful generation.

Verify that:

- Unchanged schema-owned files are skipped.
- Existing application-owned files are preserved.
- No unintended files are generated.
- No original starter-kit models are overwritten.

Do not use force-overwrite mode.

### 6.6. Domain verification boundary

Verify technical model and relation compatibility during this stage.

Full business-rule, model lifecycle, publication, upload, tag synchronization, and application workflow testing belong to Stage 05 and subsequent integration stages.

Do not report domain functionality as complete merely because the generated models are valid.

## 7. Documentation

Maintain concise project documentation.

Update existing documentation where applicable:

### `docs/project/console.md`

Document:

- Generator registration.
- Actual generator commands.
- Project model namespace configuration.
- Targeted model generation.
- Dry-run and interactive generation.
- Regeneration precautions.

Reference the existing generator README instead of duplicating its complete documentation.

### Existing starter-kit baseline and override record

Document actual modifications to original starter-kit files, including:

- Generator registration changes.
- Generator configuration changes.
- Generic namespace-resolution enhancements.
- Generic relation-resolution enhancements.

Explain why each modification is necessary and its implications for future starter-kit updates.

### `docs/project/README.md`

Update documentation references only when necessary.

Keep detailed implementation findings, legacy model inventory, design decisions, and verification results in this Stage 04 plan.

Do not create unnecessary documentation files.

## 8. Allowed changes

The expected implementation scope includes:

```text
console/modules/generator/
console/config/
common/models/project/
docs/project/
todo/04-model-generation.md
todo/starter-kit-migration.md
```

Additional focused generator or model verification files may be created under the existing test structure when justified by the approved scope.

Changes to original generator files must be limited to necessary generic improvements.

Changes to console configuration must be limited to generator registration and required integration.

Preserve unrelated source files.

## 9. Out of scope

This stage does not include:

- Additional database migrations.
- Database schema changes.
- Changes to the approved persistence contract.
- Changes to original starter-kit migrations.
- Full domain behavior integration.
- Reimplementation of article workflows.
- Upload workflow changes.
- Tag synchronization services.
- Removal of Composer packages.
- Backend search model generation.
- Backend CRUD generation.
- Backend navigation changes.
- RBAC changes.
- Frontend integration.
- API integration.
- Deployment changes.
- General application refactoring.

Do not modify original starter-kit models unless a specific change has been separately approved.

Do not modify ProjectController or existing project migration execution.

Do not introduce unrelated improvements.

## 10. Stage 05 handover

At the end of Stage 04, provide an actionable inventory for Domain Integration.

For each project model, record:

| Model | Legacy behavior | Intended destination | Required adaptation | Status |
| --- | --- | --- | --- | --- |

Identify:

- Custom model validation.
- Domain constants.
- Business methods.
- Custom query scopes.
- Custom relations.
- Behaviors.
- Audit compatibility requirements.
- Timestamp compatibility requirements.
- Optimistic-locking compatibility requirements.
- Soft-delete compatibility requirements.
- Upload and attachment handling.
- Tag synchronization.
- Mootensai replacement requirements.

Preserve existing business behavior as the authoritative reference.

Do not implement Stage 05 as part of this handover.

## 11. Progress and verification results

### Approved decisions

- Project model namespace: `common\models\project`.
- Original starter-kit model namespace: `common\models`.
- Project base model namespace: `common\models\project\base`.
- Project query namespace: `common\models\project\query`.
- Model namespace must be configurable through generator configuration.
- Generic generator implementation must remain reusable and backward-compatible.
- Original starter-kit models must remain preserved.
- Cross-namespace relations must be supported through existing or generic configuration mechanisms.
- The existing persistence contract must remain unchanged.
- No additional database changes are authorized.
- Generator execution and application testing are performed by the maintainer.

### Current progress

- Stage 01: complete.
- Stage 02: complete by maintainer direction.
- Stage 03: complete by maintainer direction.
- Representative legacy database upgrade verification: deferred.
- Stage 04 namespace decision: approved.
- Stage 04 generator preparation is implemented on dev at `fbb5d00bd26cd89584721343aa7dc754a446d64b`. Legacy source is main `a9991eeda3293b55581df55dffc6d3af2a22d127`. The starter-kit baseline is `51008f1cd926b17740f36a46744fab06bbc50a58`.
- The console controller is mapped directly as `generator`. The generator already resolved output paths and the search and CRUD model references from namespace configuration. The project now uses `common\models\project` and selects 16 tables in the configurable `master` and `transaction` groups. Optional `includedTables` limits discovery. The reusable relation resolver defaults to the selected model namespace and uses `relationModelMap` for explicit cross-namespace targets. News maps `User` to the original `common\models\User`.
- The approved persistence foundation was present only as generator templates. The five classes now exist at their configured runtime paths with the original template bytes. The persistence validator and generated-file ownership logic remain untouched.
- Source review confirms the 14 versioned tables use an `id` primary key after the Stage 02 compatibility migration. `article_tag` retains the composite `article_id, tag_id` key and `widget_image` retains its ordinary ID and integer timestamps. Generate the 12 reference and configuration tables in `master` before the four content and association tables in `transaction`. The second group selects Article and ArticleTag together and depends on the Tag model from the first group.

### Verification results

- Source review verified that the starter-kit models and persistence contract are unchanged and the five installed foundation files match the upstream templates. No application command was run by the agent.
- The maintainer's first preview transcript reported `Unknown command` for all three routes. Yii treated the first path component after a module ID as a controller ID. The direct controller map entry corrected the short routes.
- Reviewed the successful maintainer preview. Five foundation entries were skipped, 16 project tables were eligible, and all 48 CREATE entries targeted `common/models/project/`. Article uses BaseActiveRecord and BaseQuery, maps its audit relations to the original User model, and joins Tag through the prefixed article-tag table. ArticleTag uses native ActiveRecord and ActiveQuery, with required and unique rules for the composite pair and foreign-key validators targeting project Article and Tag.
- The maintainer requested only `master` and `transaction` groups. The grouping changed in configuration. The successful earlier preview covers the same tables, but each revised group still needs a targeted preview before interactive generation. Generated file inspection, lint, and repeated preview remain pending.
- Reviewed the maintainer's `master` preview. The five foundation files were skipped and all 36 CREATE entries target the approved project namespace. The preview shows versioned Tag and ordinary WidgetImage with their corresponding query inheritance. Interactive master generation was provided. The transaction preview follows inspection of the generated master models, including Tag.
- The maintainer completed interactive `master` generation. Source inspection confirmed 12 base models, 12 extended models and 12 queries at their project paths. In particular, Tag uses the versioned foundation and `{{%tag}}`, with the expected project reverse relations, and WidgetImage retains ordinary ActiveRecord and ActiveQuery. The original starter-kit model paths show no diff. The `transaction` preview is next.
- Reviewed the successful maintainer `transaction` preview. Five foundation files were skipped and 12 CREATE entries targeted the project namespace. Article maps audit relations to the original User and joins Tag via `{{%article_tag}}`. ArticleTag previews as ordinary persistence with composite uniqueness and the correct Article and Tag targets. ArticleAttachment and Document resolve the expected project foreign-key targets. Interactive transaction generation was provided.
- The maintainer completed interactive `transaction` generation. Source inspection found 16 files in each of the project base, extended and query locations, with matching model names and namespaces. The four transaction base models retain the reviewed inheritance, prefixed table names, composite pivot validation and FK relations. No original starter-kit model changes were found.

- The maintainer reported passing PHP lint for the generated models and the changed generator and foundation files. The maintainer also reported five passing runtime checks for Article audit relations, the Article-to-Tag relation, ArticleTag composite primary key, the configured table prefix, and class resolution under the original model namespace. The attached excerpt shows lint successes and SKIP entries. The five runtime results came from the maintainer's summary.
- The maintainer reported that the repeated dry-runs for `master` and `transaction` showed only SKIP. The attached excerpt shows SKIP entries and no CREATE, UPDATE, or OVERWRITE entries. The generator's existing default preservation rules remain in place.
- Stage 04 produced 48 PHP files for 16 tables. The Stage 05 handover below records deferred domain behavior. Stage 05 was not started.

### Stage 05 handover inventory

Schema attributes, database-derived rules, and foreign-key relations are generated. The responsibilities below are deferred. Extended models and query classes refer to the corresponding files under `common/models/project/`.

| Model | Legacy behavior | Intended destination | Required adaptation | Status |
| --- | --- | --- | --- | --- |
| Article | Published and draft constants, pin flags, slug, date input, thumbnail and attachment uploads, archive and published scopes, public URL, tag synchronization | Extended model and ArticleQuery | Preserve stored statuses and date meanings. Port uploader/updater aliases and custom lifecycle behavior. Replace Mootensai lock and related-record persistence with native contract mechanisms | PORT, ADAPT |
| ArticleCategory | Active/draft flags, slugging, parent hierarchy, category usage and active/root scopes | Extended model and ArticleCategoryQuery | Reuse schema relations and preserve legacy ordering and filtering | PORT, ADAPT |
| ArticleAttachment | Article link, storage URL, timestamp behavior, labels and file validation | Extended model | Reuse schema relation and reconcile legacy timestamps with shared audit lifecycle | PORT, ADAPT |
| ArticleTag | Composite link validation and membership in tag synchronization | Extended pivot model and Article | Preserve composite identity and native link operations | PRESERVE, ADAPT |
| Author | Image upload, public identity, URL, labels and social accounts | Extended model | Preserve public behavior and review office-related rules under the shared soft-delete scope | PORT, ADAPT |
| AuthorSocialAccount | Primary and visible flags, title and profile rules | Extended model | Preserve flag values and class references for author, office and platform | PORT |
| Document | Upload rules and type-specific extensions, visibility and type flags, file URL and storage path | Extended model | Preserve document-type validation, metadata and storage behavior | PORT, ADAPT |
| DocumentCategory | Custom category rules and office/document relationships | Extended model | Retain domain-only validation and review any relation aliases used by callers | PORT |
| JobTitle | Custom rules, labels and office/staff associations | Extended model | Keep business validation outside the generated base | PORT |
| Office | Custom rules and reverse domain relations | Extended model | Keep caller-used aliases and verify any legacy relations without a current schema target before porting | PORT, ADAPT |
| OfficeSocialAccount | Primary and visible flags, validation and labels | Extended model | Preserve flag values and the office/platform relationship semantics | PORT |
| SocialPlatform | Custom code and title/URL validation and reverse relations | Extended model | Use final migrated `title` and `url` columns and preserve caller-used relation names | PORT, ADAPT |
| Staff | Status and gender constants, upload, public URL/view URL and staff search behavior | Extended model, with feature search behavior retained for later integration | Preserve legacy flags, personnel and image rules, and public routes | PORT, ADAPT |
| StaffSocialAccount | Primary and visible flags, validation and labels | Extended model | Preserve flag values and staff/office/platform relationships | PORT |
| Tag | Slugging, article relation and tag weights, not-deleted and published-article scopes | Extended model and TagQuery | Use shared audit and soft-delete behavior while preserving aggregation and public filtering | PORT, ADAPT |
| WidgetImage | Image upload, validation, integer timestamps and cache invalidation | Extended model | Keep ordinary Yii persistence and preserve cache behavior | PORT, PRESERVE |

For versioned models, replace legacy UUID, audit, locking and soft-delete implementations with the shared foundation where equivalent. Preserve application behavior formerly embedded in legacy base classes, including custom relation names and query semantics needed by callers. Keep the starter-kit User, Page and other unaffected models in place.

## 12. Completion

Update the master migration plan after completing Stage 04.

Report:

- Generator registration and configuration.
- Implemented configurable namespace support.
- Generated project models.
- Preserved original starter-kit models.
- Cross-namespace relation support.
- Actual upstream modifications.
- Verification results.
- Pending checks and blockers.
- Stage 05 handover inventory.

Do not commit or push changes.

Do not modify main.

Do not execute Stage 05 without maintainer authorization.
