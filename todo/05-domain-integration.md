# Domain Integration

**Role: WHAT TO IMPLEMENT.** Status: complete.

Master plan: [Starter Kit Migration](starter-kit-migration.md). Dependencies: 04.

## 1. Objective and prerequisites

Restore the existing Yii2 News domain behavior on the model foundation generated in Stage 04. This is structural refactoring, not a redesign of business logic.

Follow [project instructions](../.agents/project.md), [TODO workflow](README.md), and the [Stage 04 verification and handover inventory](04-model-generation.md#stage-05-handover-inventory). Use main as the functional reference and dev as the implementation foundation.

Stage 04 is complete: 16 base models, 16 extended models and 16 query classes exist under common/models/project. Maintainer-reported lint, five runtime checks and repeat previews passed. The representative legacy database upgrade remains deferred as approved in Stages 02 and 03.

Use the existing database after approved migrations, including m261222_120000_normalize_news_persistence. No additional schema or persistence-contract changes are authorized.

## 2. Requirements and scope

### 2.1. Model ownership and integration

- Port legacy custom behavior into common/models/project/*.php and common/models/project/query/*.php, using the Stage 04 handover as the starting inventory.
- Keep common/models/project/base/ generator-owned and unchanged. If a schema-generated defect is found, report it and obtain approval for a generator correction and maintainer-run regeneration rather than editing generated code.
- Preserve original starter-kit models, foundation, generator configuration, migrations and console integration. Use common/models/User and other unaffected starter-kit classes where applicable.
- Compare legacy base, extended and query classes and actual backend/frontend/API consumers before porting methods. Preserve signatures, virtual attributes, constants, labels, relation names, return values and observable behavior that existing callers rely on.
- Merge parent rules, behaviors, labels and lifecycle hooks appropriately; avoid blindly concatenating conflicting validators or registering duplicate behaviors. Preserve schema constraints and protected internal attributes.
- Port only existing shared services, helpers or behaviors required by domain logic. Keep existing application-layer orchestration in its current responsibility; defer controller, search, view, route and permission integration to the respective later stages.

### 2.2. Native persistence compatibility

Use common/base/BaseActiveRecord, BaseQuery, AuditBehavior and UuidBehavior for the 14 versioned tables. Keep ArticleTag and WidgetImage on ordinary Yii persistence.

Replace legacy Mootensai UUIDBehavior, RelationTrait and OptimisticLockValidator in project domain code with the existing native mechanisms. Do not copy obsolete legacy base classes wholesale.

- UUID: preserve existing valid identifiers; ensure new records receive UUIDs through the foundation. Do not regenerate identifiers on update.
- Audit: use the foundation's UTC audit writes and actor resolution, including console/guest contexts. Preserve stored historical timestamps. Inspect legacy local-time input, display, publication and archive calculations; do not silently reinterpret historical DATETIME values or change publication timing. Report any unresolved semantic conflict before implementation.
- Soft delete: use is_deleted and BaseQuery active/deleted/withDeleted scopes instead of relying on deleted_by = 0. Preserve public visibility and intentional administrative access. Check aliases, joins, counts and eager loading. Distinguish soft deletion from physical pivot deletion. Preserve legacy delete side effects only where required.
- Locking: use verlock and native optimistic locking. Keep internal attributes out of mass assignment; validate and compare the submitted expected version explicitly at the relevant write boundary. Do not reload the current version in a way that permits stale edits. Preserve failure handling for stale writes and soft-delete/restore conflicts. Record controller-level integration requirements for Stage 06.
- Preserve ordinary persistence for the composite article_tag identity and WidgetImage integer timestamps. Do not apply the versioned foundation to these tables.

Do not change the shared foundation merely to accommodate a single domain model. Report genuine incompatibilities and obtain approval before altering shared or generator-owned code.

### 2.3. Domain behavior inventory and porting

Use the detailed Stage 04 handover and verify each item against main. The following is the minimum coverage; it does not authorize new features.

| Model | Responsibilities to preserve |
| --- | --- |
| Article | Published/draft and pin constants, slug, date input, author/category, thumbnail and attachments, URL, archive/published scopes, tag membership, counters, legacy relation aliases |
| ArticleCategory | Active/draft flags, slug, hierarchy, root/active scopes, category usage and ordering |
| ArticleAttachment | Article relation, storage URL, validation, labels and audit compatibility |
| ArticleTag | Composite identity, membership and native link validation |
| Tag | Slug, article relations, tag weights, active/published filtering and aggregation |
| Author | Public identity and URL, image upload, office and social relations |
| AuthorSocialAccount | Primary/visible flags, title/profile rules and relations |
| Document | Type and visibility flags, type-specific file validation, upload metadata, storage path and URL |
| DocumentCategory | Domain validation, office/document relations and caller-used aliases |
| JobTitle | Domain rules, labels and office/staff relations |
| Office | Domain rules and reverse relations; verify legacy aliases against actual schema |
| OfficeSocialAccount | Primary/visible flags, validation, office/platform relations |
| SocialPlatform | Code/title/URL rules, final title/url column names and reverse relations |
| Staff | Status/gender constants, image upload, personnel rules, public URLs; defer feature-specific search integration |
| StaffSocialAccount | Primary/visible flags, validation and staff/office/platform relations |
| WidgetImage | Upload, validation, integer timestamps and cache invalidation |

For each model, record the legacy source, destination, retained behavior, adaptation and status. Distinguish database-generated relations from custom aliases and domain rules. Do not invent missing schema relationships.

### 2.4. Article, publication and tags

Preserve legacy published status 1 and draft status 2, pin values, slug and date behavior. The generated schema default for status is 0; inspect existing legacy handling of this value and explicitly preserve actual behavior rather than rewriting stored statuses or adopting starter-kit constants. Keep publication-date boundaries, archive ordering, category usage, tag weights and public filtering consistent with main.

Preserve the legacy attachment, uploader/updater and other caller-used relation names where they differ from generated relation names (such as articleAttachments, createdBy and updatedBy). Reuse generated relations when equivalent.

Review the existing tag synchronization and other related-record saves. Preserve the distinction between omitted input and an explicit empty selection, existing membership, validation and failure semantics. Use native Yii transactions for related database writes when needed to prevent partial changes; do not silently delete or recreate unrelated links, tags or attachments. Check stale-version handling before dependent writes. Avoid changing view_count as a side effect of unrelated saves. Preserve existing counter behavior and record any controller-side integration needed later.

### 2.5. Files, validation and shared helpers

Preserve existing upload input names, file type/size rules, storage components, URL/path generation, replacement and deletion semantics, widget cache invalidation and existing validation messages where relevant. Reuse starter-kit file storage and existing project helpers instead of adding new storage abstractions.

Review database and file-storage failure paths separately; a database rollback does not undo filesystem changes. Preserve existing files on failed replacement and avoid unexpected deletion or orphaning. Use focused adaptations where required; record any behavior that requires later form/controller integration.

### 2.6. Dependency and application boundaries

Audit remaining Mootensai references and distinguish active project domain dependencies from legacy callers or dependencies outside this stage. Do not change composer.json, composer.lock or remove packages without separate approval. Record remaining consumers and the stage responsible for migrating them.

Do not switch existing backend/frontend/API workflows to incomplete project models in this stage. Inventory required import, relation, search, form, permission and route changes for Stages 06–08. Avoid activating incompatible duplicate write paths. Do not claim end-to-end application compatibility before those integrations.

## 3. Implementation checklist

- [x] Inspect current dev, pinned main and Stage 04 handover; record exact refs and model-by-model inventory.
- [x] Identify existing callers and compatibility conflicts; obtain approval only for necessary scope changes.
- [x] Port reference/configuration models and custom query scopes, then dependent content and association models as appropriate.
- [x] Integrate native audit, UUID, locking and soft-delete behavior without changing generated base files.
- [x] Port Article publication, tags, attachments, document/staff/office/social and WidgetImage behavior.
- [x] Review related-record atomicity, validation and file/cache side effects.
- [x] Audit remaining Mootensai consumers and preserve package manifests.
- [x] Add focused domain tests under the existing test structure.
- [x] Provide relevant manual verification commands.
- [x] Record maintainer lint, foundation preview and ProjectDomainTest results.
- [x] Verify protected starter-kit, generator-owned, migration and console files remain unchanged through direct source inspection.
- [x] Document implemented domain behavior and compatibility decisions.
- [x] Record actionable Stage 06–08 handover and update master status.

## 4. Acceptance criteria

- All 16 project models have their required legacy domain responsibilities implemented or explicitly documented as deferred application-layer work.
- Existing business rules, public methods, relations, constants, stored status semantics and workflows are preserved.
- Project domain code uses the native persistence foundation where applicable; no Mootensai persistence references remain in implemented project domain code.
- UUID, audit, safe attributes, optimistic locking, soft delete/restore and query visibility behave correctly; historical dates and identifiers are preserved.
- Related database writes are consistent on success and failure; uploads and cache effects retain required behavior.
- No additional migration, schema change, generated base edit, unrelated upstream modification or package change is introduced.
- Actual focused verification results and pending checks are recorded separately.

## 5. Verification plan

Follow the execution policy in project.md. The agent inspects and edits source, tests and Git directly; the maintainer runs PHP lint, console commands and tests. Use the prepared disposable test database, not an operational database. Do not repeat Stage 04 generation or Stage 02/03 setup checks without a concrete need.

Prioritize focused unit and database integration tests for:

- Legacy validation, constants, relation aliases and query scopes, including publication boundaries, deleted records and joined aliases.
- UUID creation/stability, audit actor/time behavior, protected attributes, stale edits, soft-delete/restore conflicts.
- Article tag membership, composite keys, omitted versus empty input, failed related writes and rollback.
- Document, attachment, author/staff image and widget validation, storage/cache effects where testable.
- Representative model operations and unchanged counters/relationships.

Use actual test entry points and suites discovered in the repository. Run shared-database suites sequentially. Report verification that cannot be performed or requires later application integration as pending; do not claim end-to-end behavior from model tests alone.

## 6. Allowed changes and exclusions

Expected changes: common/models/project/ extended models and query classes (excluding base/), necessary project-owned shared services/helpers/behaviors, focused tests, relevant concise docs/project documentation, this plan and the master status.

Out of scope: database changes, migration changes, generated base edits, generic generator or foundation changes, original starter-kit model changes, ProjectController changes, package removal, backend CRUD/search/forms/navigation/RBAC, frontend/theme/routes, API integration, deployment and unrelated refactoring. Obtain explicit approval for necessary exceptions.

## 7. Handover and progress

Record for each affected consumer: legacy path and method, canonical project model, required adaptation, responsible next stage and any unresolved risk. Stage 06 covers backend controller/search/form/permission wiring, Stage 07 frontend behavior and public URLs, Stage 08 API behavior.

- Reviewed and implemented on dev `8799b862645154f3fd669127ced4a773c8b02fde` against legacy main `a9991eeda3293b55581df55dffc6d3af2a22d127`. Starter-kit baseline is `51008f1cd926b17740f36a46744fab06bbc50a58`.
- Stage 04 is complete. Representative legacy upgrade verification remains deferred by maintainer direction.

### Model responsibilities

| Project model | Source behavior carried forward |
| --- | --- |
| Article | Published 1, draft 2, pin flags, stable slug, HTML datetime-local normalization, public URL, author/category, user uploader/updater aliases, thumbnail and attachments, tag titles and keywords. ArticleQuery supports published and archive reads with alias-aware filtering. Status 0 remains an existing schema value and is excluded from publication. |
| ArticleCategory | Active/draft options, immutable title slug, parent and child relations, root and active scopes, usage counts and title ordering. Usage excludes soft-deleted articles. |
| ArticleAttachment | Reuses schema validation and Article relation. Preserves storage URL and labels and uses shared audit. |
| ArticleTag | Uses the generated composite key rules and native Article/Tag foreign-key validation. Membership changes use that same pivot table. |
| Tag | Immutable unique slug, existing Article relation, active tag and published article scopes, and pivot-weight aggregation. Slug checks include soft-deleted rows to match database uniqueness. |
| Author | Reuses schema rules and office/social relationships. Preserves the image field, upload metadata, URL and title/email public identity. |
| AuthorSocialAccount | Preserves numeric visibility and primary flags, required platform, labels and distinct author/platform validation message. |
| Document | Preserves visibility and type options, type-specific filename validation, upload metadata, URL and local file lookup. File lookup checks the legacy candidate roots and stays inside the resolved root. |
| DocumentCategory | Generated schema rules and office/document relations cover the legacy model. The legacy recursive rules-array replacement is replaced by the generated rules. |
| JobTitle | Uses schema rules and office/staff relations, with legacy field labels. |
| Office | Uses generated rules and reverse relations. The legacy `employments` accessor delegates to the existing JobTitle relation. |
| OfficeSocialAccount | Preserves primary and visible flags, required platform, labels and distinct office/platform validation message. |
| SocialPlatform | Retains the migrated code/title/url fields, uniqueness and reverse relations through generated rules. |
| Staff | Preserves status/gender constants and labels, required initial through schema rules, image metadata, and public URLs. |
| StaffSocialAccount | Preserves flag values, required platform, labels and distinct staff/platform validation message. |
| WidgetImage | Preserves ordinary persistence, integer timestamps, unique key and image-required-on-create rule. Invalidates project and legacy cache keys through the existing cache behavior. |

### Persistence and files

- Versioned models use the existing UUID, audit, optimistic lock and soft deletion foundation. New audit timestamps use UTC. Existing values and datetime-local publication inputs retain their wall-clock meaning. Article publication and archive compare against MySQL `NOW()`. Category usage and tag weights use the PHP application's local date boundary as in main. Deployments with different PHP and MySQL timezones must reconcile those existing conventions before changing them.
- Article insertion and updates use Yii transactions. Tags and attachments are reconciled only when supplied or changed. Empty lists clear membership while omitted fields preserve it. A related-only edit still advances the locked parent version before dependent writes. Attachment failures roll back the article and pivot changes. Existing attachment records are matched by path and keep their IDs when retained. Removed attachments are soft-deleted and keep their files for restore.
- Filekit keeps the legacy model input and metadata keys. Single-file cleanup waits for transaction commit and checks for remaining references in the owning table. Soft-deleting a versioned model retains its file. Physical widget removal still cleans up its file. Actual upload endpoint checks and cleanup of newly uploaded files never accepted by a record belong to the application-layer handover.
- No Mootensai persistence dependency was found in the dev project domain source or package manifests. The remaining tracked dev references are IDE exclusions. Legacy main still has Mootensai model behaviors and Gii registration. No package or IDE file was changed.

### Stage 06–08 handover

| Stage | Legacy callers | Required adaptation |
| --- | --- | --- |
| 06 | `backend/modules/content/controllers/ArticleController.php`, its article form and searches, and the author, staff, document and office CRUD controllers using DataListService | Import the project models and retarget lookup data. Submit the lock value separately from model attributes. Article updates can use `saveWithExpectedVersion()`. Other versioned writes must compare the submitted version with `matchesLockVersion()` before native updates, deletes and restores. Preserve omitted versus explicit empty upload/tag fields, retain access checks, and keep upload validation at the endpoint. |
| 06 | `backend/modules/content/controllers/DocumentController.php` and `backend/modules/widget/controllers/ImageController.php` | Retain the existing authorized download and counter behavior, use the project Document file lookup, and switch widget uploads/cache consumers together. |
| 07 | `frontend/controllers/ArticleController.php`, `common/service/ArticleService.php`, Bootstrap4News article/category and tag consumers | Retarget publication, archive, category usage, tag weights and storage URLs to project models. Carry forward one counter increment per view. Review explicit table aliases and filter soft-deleted related rows in manual joins. |
| 07 | `frontend/controllers/DocumentController.php`, author/staff views, `common/service/LayoutService.php` | Use the project download path and public URL methods, preserve existing download/view counters and social visibility filtering, and retain layout cache keys. |
| 08 | `api/modules/v1/controllers/ArticleController.php` and `api/modules/v1/resources/Article.php` | Retarget the query and resource without changing published-only visibility or category, attachment and tag serialization. |

### Verification

- Direct source checks found no changes to generator-owned base models, starter-kit models/foundation, migrations, generator configuration, package manifests, or Stage 03 console code. `git diff --check` passed.
- Added `tests/common/unit/ProjectDomainTest.php` for publication and aggregate queries, UUID and protected fields, stale edits and soft-delete/restore, explicit empty lists, rollback after attachment failure, document validation and widget cache invalidation.
- The maintainer explicitly deferred PHP lint and the focused Codeception `ProjectDomainTest` verification and authorized Stage 06 to proceed. These checks were not executed or recorded as passed.
- Verification resumed on dev `75a41e54d43fafede9afd05c6b37735bde107e9f`. Stage 06 already verified stale Article submissions cannot write tags, untracked upload metadata is rejected, and missing downloads leave the counter unchanged. Stage 06 also reported passing lint for the authorized ArticleAttachment return-type fix. These checks do not need repetition for Stage 05.
- Source review verified that all five upload-capable project models use `common\behaviors\UploadBehavior`. Its generator template is byte-identical to the runtime class and `foundationFiles` includes its runtime path. The old project-specific behavior path is absent. The maintainer will confirm the sixth foundation file appears as unchanged in a dry run.
- The outstanding focused unit run covers UUID, audit, protected fields, native lock and soft-delete behavior, publication scopes, related-write rollback, omitted and empty input, document validation, and cache invalidation. Added a file lifecycle case that checks a thumbnail replacement inside a rollback transaction using isolated temporary files. It verifies metadata on reload and retention of the previous file through rollback. No changes to Stage 06 routes, forms, controllers, permissions or tests were needed.
- The maintainer reported passing lint for all 18 listed files and an unchanged six-file foundation preview, including UploadBehavior. The document validation and widget cache case passed. The three write tests initially stopped because the common unit app's default web User component had no identity class. The focused test now supplies the existing starter-kit identity class with sessions disabled and checks that guest-created articles have a null audit actor.
- The maintainer reported passing lint for the corrected `ProjectDomainTest.php` and `OK (3 tests, 45 assertions)` on the focused rerun. The rerun verified versioned writes and publication scopes, related-record rollback and explicit empty input, and retention of the previous thumbnail through rollback. All four ProjectDomainTest cases have a reported pass across the two runs.
- Stage 05 verification is complete. Stage 06 browser verification of successful upload, download and widget writes retains its existing status.
