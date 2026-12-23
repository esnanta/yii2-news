# Backend Integration

**Role: WHAT TO IMPLEMENT.** Status: proposed / pending implementation.

Master plan: [Starter Kit Migration](starter-kit-migration.md). Dependencies: 05.

## 1. Objective and prerequisites

Restore Yii2 News backend workflows using the project models in common/models/project and the existing starter-kit backend. This is structural refactoring, not a redesign of the backend, permissions or business rules.

Follow [project instructions](../.agents/project.md), [TODO workflow](README.md), and the [Stage 05 handover](05-domain-integration.md#stage-0608-handover). Use main as the functional reference, dev as the implementation foundation, and the pinned starter-kit baseline for upstream preservation.

Stage 04 is complete. Stage 05 source implementation is prepared, but the master plan and Stage 05 verification record still show maintainer verification pending. Before activating project backend workflows, obtain actual Stage 05 verification results or explicit maintainer direction to defer them. Do not mark Stage 05 complete automatically or repeat already completed checks.

Use the prepared database after the approved migrations. No additional database or package changes are authorized.

## 2. Requirements and scope

### 2.1. MVC placement and upstream preservation

Port necessary News-specific controllers, search models and views from main into the standard backend structure:

- backend/controllers/
- backend/models/search/
- backend/views/<controller-id>/

Use common/models/project as the canonical News model namespace. Preserve original starter-kit models, common/base, generated project base models and shared foundation behaviors, including the relocated common/behaviors/UploadBehavior.php.

Preserve backend/modules/content in its original starter-kit form wherever practical; compare with the pinned upstream baseline and do not overwrite unrelated files. Preserve the Page feature when it remains compatible. Keep widget, file, system, translation, RBAC and user features in their existing starter-kit locations unless a specific News compatibility requirement justifies a focused change.

Inventory all legacy actions, search classes, views, partials, routes, form names and permissions before porting. In main, several search classes live under common/models/search, while Article and ArticleCategory searches live inside the content module. Move project-specific backend searches to backend/models/search; do not duplicate domain logic in them.

### 2.2. Resource and route inventory

The following controller IDs are proposed standard Yii MVC routes. Confirm actual legacy actions, links and naming before implementation, and record the final old-to-new route map.

| Resource | Proposed backend controller ID | Main requirements |
| --- | --- | --- |
| Article | article | Editor, publishing, pin, tags, thumbnail, attachments, author/category filters and sorting |
| ArticleCategory | article-category | Hierarchy, category options, status and validation |
| Author | author | Profile, image, office and social account links |
| AuthorSocialAccount | author-social-account | Owner/platform selection, primary and visibility flags |
| Document | document | Type/category/office filters, upload, authorized download and counter |
| DocumentCategory | document-category | Category and office relations |
| JobTitle | job-title | Existing validation and office/staff links |
| Office | office | Organization details and related resources |
| OfficeSocialAccount | office-social-account | Owner/platform, primary and visibility |
| SocialPlatform | social-platform | Code, title, URL and platform options |
| Staff | staff | Personnel fields, status/gender, photo and relations |
| StaffSocialAccount | staff-social-account | Owner/platform, primary and visibility |
| WidgetImage | widget-image | Existing image management, cache keys and upload workflow |

ArticleAttachment and ArticleTag are managed through Article where that matches main. Do not expose independent CRUD simply because a table or permission exists. Inspect actual consumers first. Tag management remains part of Article unless an independent legacy workflow is found.

Evaluate WidgetImage separately: main uses widget/image with a combined index/create action. Preserve that workflow and route compatibility, adapting the HTTP method contract deliberately rather than blindly inheriting an incompatible index-only-GET restriction. Prefer standard MVC placement for the News-specific feature, retaining a safe compatibility route only where needed. Do not modify unrelated widget modules.

Page is an existing starter-kit resource; compare legacy custom behavior and preserve any required News differences without duplicating its model or unnecessarily relocating the upstream implementation.

### 2.3. Routes and duplicate write paths

The original content Article and Category controllers use starter-kit models that are incompatible with the normalized News schema. Preserving their source does not mean leaving them executable.

Use a minimal application configuration or access/routing mechanism to disable or safely forward incompatible legacy routes to the canonical News controllers. Preserve legitimate old bookmarks and form/link behavior where feasible; never redirect a write in a way that drops the method, payload, CSRF protection or expected version. Block unsupported legacy writes explicitly. Test direct route access, not just menu visibility. Keep compatible content/page routes working.

Review backend/config/web.php, backend/config/_urlManager.php and existing global access behavior. Avoid unnecessary module forks or changes to upstream controller files. If a source change is unavoidable, document the reason and impact on upstream updates.

### 2.4. Authorization and RBAC

Inspect existing starter-kit roles and the already applied project RBAC migration m260406_090000_init_content_menu_permissions. It defines camelCase resource permission prefixes (articleCategory, authorSocialAccount, documentCategory, jobTitle, officeSocialAccount, socialPlatform, staffSocialAccount, etc.) with index/view/create/update/delete actions.

Do not derive permission names mechanically from kebab-case controller IDs. Preserve existing permission identities, assignments, inherited roles and any ownership rules. Reuse BaseController::checkAccess() and existing Yii access control as appropriate.

The project migration grants read permissions to user and CRUD permissions to manager/administrator, but the current backend global access admits manager/administrator generally. Compare effective legacy access rules and resolve the distinction between granted permissions and backend admission before changing access. Do not broaden backend access globally or weaken system/user/RBAC protections. Record a permission matrix for each resource/action and guest, user, manager, administrator; obtain approval for any change to the effective policy or permission data.

Enforce checks on every action, including downloads, AJAX validation, lookup endpoints, direct URLs and related writes. Menu visibility and action buttons must reflect the same authorization but are not substitutes for checks.

Use existing permission identities for existing operations. If a restore action or new permission is necessary, confirm legacy intent and obtain approval for permission additions or migration; do not edit historical RBAC migrations or reset assignments.

### 2.5. Native persistence and concurrency

Use the shared common/base/BaseController where compatible. It provides checkAccess(), requireExpectedVersion(), flashSuccess() and a standard HTTP method contract. Preserve CSRF protection and use appropriate VerbFilter rules for additional actions.

For versioned project models:

- Include the original verlock value in update/delete forms and restore forms where applicable, separately from mass-assigned domain attributes. Preserve the submitted value during validation errors; never silently refresh it to bypass stale edits.
- Validate expected versions using requireExpectedVersion() or equivalent existing foundation methods. Reject malformed/missing versions and return a controlled conflict on stale writes. Article can use saveWithExpectedVersion(). Catch native StaleObjectException including a race after the initial comparison.
- Use model save/delete/softDelete/restore contracts; check actual outcomes before success flashes or redirects. Do not use legacy loadSafely/saveSafely/deleteSafely or Mootensai validators/traits, bypass locking with updateAll, or physically delete versioned records.
- Normal searches and lookups exclude deleted rows. Use withDeleted/deleted scopes only for deliberately authorized workflows. Preserve related-record consistency and avoid exposing deleted content through joins.
- Keep WidgetImage and ArticleTag ordinary persistence; do not add fictitious version fields.

Do not introduce new domain business rules in controllers. If a Stage 05 defect prevents integration, report and obtain approval for a focused correction; do not change generated base files, generic foundation or schema to work around it.

### 2.6. Search, forms and existing backend behavior

Preserve legacy search parameters, filters, sorting, pagination, labels, validation messages, editors, upload widgets, date input, related-resource navigation and redirects where practical. Use alias-aware queries and canonical project classes. Preserve Article published/draft values (1/2), pin values, date semantics and existing status 0 handling; do not substitute upstream Article constants.

Port only required shared helpers such as the legacy DataListService and FormAjaxValidationTrait if absent. Use project model lookups while retaining starter-kit Page lookups. Inspect shared callers before changing shared code; avoid premature frontend/API integration.

Article forms must preserve tagTitles and attachment input semantics: omitted means unchanged; explicit empty means clear. Keep existing model transaction handling; do not perform a second independent synchronization in the controller. Preserve thumbnail and upload metadata names, and the original edit version across AJAX validation and failed submissions.

Review actual upload endpoints, permissions, allowed file types/sizes, file metadata ownership and storage paths. Reuse Filekit and common/behaviors/UploadBehavior without replacing it. Keep previous files on failed saves and soft-deleted records; avoid deleting files still needed by another record. Assess cleanup of newly uploaded but unaccepted files using existing mechanisms; do not introduce an unrelated storage subsystem. Preserve WidgetImage cache invalidation and ordinary deletion behavior.

Document downloads must use project Document::getStorageFilePath(), enforce document.view and other existing access restrictions, reject missing or invalid paths, preserve download filename/type, and increment download_count once for a valid authorized download according to legacy behavior. Do not add a second increment or permit path traversal.

Use the existing generator only for missing scaffolds if beneficial. Inspect configured namespace, permission prefix and target paths first. Maintainer runs targeted dry-run and interactive generation; never use force or overwrite ported views/controllers. Generated generic CRUD is not a substitute for custom workflows, permissions or related records.

### 2.7. Navigation, layout and shared features

Use the existing AdminLTE backend layout and sidebar under backend/views/layouts/common.php (invoked by the existing layout). Make minimal changes to integrate News resource groups, links and permission-based visibility. Preserve upstream menus, user controls, system settings and unrelated widgets. Update breadcrumbs, grid actions, relation links and route references together.

Review legacy file/system/widget/RBAC changes and keep existing upstream security improvements. Preserve backend login, user management, Page and unrelated starter-kit workflows. Keep frontend Bootstrap4News, public routes and API unchanged until Stages 07–08.

## 3. Implementation checklist

- [ ] Confirm Stage 05 runtime verification or explicit maintainer deferral.
- [ ] Inspect pinned main, current dev and starter-kit baseline; record exact refs and actual MVC/resource inventory.
- [ ] Record route, model, permission and form/search mapping, including Page and WidgetImage decisions.
- [ ] Port necessary project controllers, backend searches, views and shared helpers.
- [ ] Integrate native version handling, validation, soft delete and related-record workflows.
- [ ] Preserve upload, authorized download, counter and widget cache behavior.
- [ ] Integrate navigation, links and permission visibility.
- [ ] Disable or safely forward incompatible upstream Article/Category routes; verify direct access.
- [ ] Preserve existing RBAC identities, effective access policy and upstream modules.
- [ ] Add focused backend functional tests under the existing test structure where justified.
- [ ] Provide relevant manual lint/test commands and record actual maintainer results.
- [ ] Inspect protected files and document actual upstream overrides.
- [ ] Record frontend/API handover and update master status.

## 4. Acceptance criteria

- Required News backend workflows use canonical project models and standard backend MVC placement, with any justified exception documented.
- Original starter-kit content source remains preserved wherever practical; compatible Page and unrelated modules continue to work.
- No incompatible duplicate write paths remain accessible, including direct old URLs.
- Legacy forms, editors, filters, related resources, upload and download behavior are retained.
- Every action enforces the intended permission, ownership and HTTP method; existing role assignments are preserved.
- Versioned writes reject stale/malformed submissions without partial writes or false success, and ordinary resources retain their persistence semantics.
- No unapproved database, dependency, generic generator, foundation or generated base changes.
- Actual verification evidence and pending checks are recorded separately.

## 5. Verification plan

Follow project.md execution policy. The agent performs source inspection, Git comparisons and test implementation directly; the maintainer runs lint, Yii commands and tests on a disposable prepared database. Use actual Codeception entry points/suites and run shared database tests sequentially.

Prioritize focused functional checks:

- Guest/user/manager/administrator admission, each action's permission and ownership, navigation visibility, direct legacy route access and forbidden mutations.
- Article creation/editing, search, publication flags, AJAX validation, tags/attachments, stale version including related-only edits, omitted versus explicit empty fields and rollback.
- Representative reference-resource CRUD, soft deletion/restore where applicable, and ordinary WidgetImage create/update/delete with cache effects.
- Upload metadata and endpoint validation, failed replacement, authorized document download, missing file and counter behavior.
- HTTP methods, CSRF, protected attribute injection and expected-version validation.
- Regression of compatible Page, login, user/RBAC, storage and existing widgets as relevant to the changes.

Do not run unrelated full suites merely for completeness. Record manual browser checks where automated coverage is impractical. Do not claim application-wide compatibility from backend-only checks.

## 6. Allowed changes and exclusions

Expected scope: backend/controllers, backend/models/search, backend/views, focused backend configuration and route/access integration, necessary project-owned shared helpers, focused tests, concise docs/project records, this plan and master status.

Preserve upstream module sources, generated project base models, original starter-kit models, generator configuration and shared foundation. Obtain approval for necessary exceptions, new migrations, permission data changes, Composer/npm changes or Stage 05 corrections.

Out of scope: database restructuring, package removal, full frontend or API integration, theme changes, deployment, unrelated refactoring and new features.

## 7. Progress and handover

- Reviewed dev snapshot: fe5393d20cc6c1b4da6545a0e62d991cbd89a8c4; main: a9991eeda3293b55581df55dffc6d3af2a22d127; starter-kit baseline: 51008f1cd926b17740f36a46744fab06bbc50a58.
- Stage 04 complete. Stage 05 source prepared, runtime verification pending in the repository.
- UploadBehavior now exists in common/behaviors and generator foundation templates, registered in foundationFiles; five project models import the shared class. Old project behavior path is absent. Runtime and template differ only in BaseActiveRecord import style; no functional difference identified by source inspection. Foundation/Stage 05 runtime verification and updating stale foundation documentation remain pending unless maintainer reports completion.
- Stage 06 implementation: none. Verification: not run. Blocker before activation: confirm Stage 05 verification or explicit deferral.

Record final route/permission map, actual changes and verification, remaining frontend/API callers, required import and URL adaptations, cache and download compatibility risks. Update master status based on evidence. Do not commit or push implementation changes. Stop after Stage 06; do not start Stage 07 without authorization.
