# Domain Integration

**Role: WHAT TO IMPLEMENT.** Status: proposed / pending implementation.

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

- [ ] Inspect current dev, pinned main and Stage 04 handover; record exact refs and model-by-model inventory.
- [ ] Identify existing callers and compatibility conflicts; obtain approval only for necessary scope changes.
- [ ] Port reference/configuration models and custom query scopes, then dependent content and association models as appropriate.
- [ ] Integrate native audit, UUID, locking and soft-delete behavior without changing generated base files.
- [ ] Preserve Article publication, tags, attachments, document/staff/office/social and WidgetImage behavior.
- [ ] Review related-record atomicity, validation and file/cache side effects.
- [ ] Audit remaining Mootensai consumers and preserve package manifests.
- [ ] Add focused domain tests under the existing test structure where justified.
- [ ] Provide relevant manual verification commands and record actual maintainer results.
- [ ] Verify protected starter-kit, generator-owned, migration and console files remain unchanged through direct source inspection.
- [ ] Document only necessary implemented project behavior and actual overrides.
- [ ] Record actionable Stage 06–08 handover and update master status.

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

- Reviewed dev snapshot: cec80320be5f48a9158f1b5b95efb13fbdf81c79.
- Stage 04 complete; 48 generated PHP files for 16 tables are present. Its verification and handover are recorded in the Stage 04 plan.
- Stage 05 implementation: none.
- Stage 05 verification: not run.
- Representative legacy upgrade verification: deferred by maintainer.
- Pending: implementation and verification checklist; blockers to be assessed during domain inspection.

Update this plan and master status using actual evidence. Do not commit or push implementation changes. Stop after Stage 05; do not begin Stage 06 without authorization.
