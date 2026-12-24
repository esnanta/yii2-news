# Backend Integration

**Role: WHAT TO IMPLEMENT.** Status: implementation prepared / maintainer verification pending.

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

Main uses widget/image with a combined index/create action. Preserve that workflow at the canonical widget-image route, with POST using create access. Other widget modules retain their existing routes.

Page is an existing starter-kit resource; compare legacy custom behavior and preserve any required News differences without duplicating its model or unnecessarily relocating the upstream implementation.

### 2.3. Routes and duplicate write paths

The original content Article and Category controllers use starter-kit models that are incompatible with the normalized News schema. Preserving their source does not mean leaving them executable.

The maintainer confirmed that legacy backend URLs require no compatibility routes. Use the existing GlobalAccessBehavior rules to deny direct access to content/article and content/category. Use canonical routes for News menus, forms, breadcrumbs, grid actions, links and uploads. Test direct access for reads and writes, and keep content/page working.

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

- [x] Record explicit maintainer deferral of Stage 05 runtime verification.
- [x] Inspect pinned main, current dev and starter-kit baseline; record exact refs and actual MVC/resource inventory.
- [x] Record route, model, permission and form/search mapping, including Page and WidgetImage decisions.
- [x] Port necessary project controllers, backend searches, views and shared helpers.
- [x] Integrate native version handling, validation, soft delete and related-record workflows.
- [x] Implement upload, authorized download, counter and widget cache integration.
- [x] Integrate navigation, links and permission visibility.
- [x] Deny direct access to the incompatible starter-kit Article and Category routes in the existing global access rules.
- [x] Preserve existing RBAC identities, effective access policy and upstream modules.
- [x] Add focused backend functional tests under the existing test structure.
- [x] Provide relevant manual lint/test commands.
- [ ] Record actual maintainer results, including direct route, permission, write and upload checks.
- [x] Inspect protected files and document actual upstream overrides.
- [x] Record frontend/API handover and update master status.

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

- Stage 04 is complete. The maintainer deferred Stage 05 PHP lint and `ProjectDomainTest` and authorized Stage 06 activation. Neither deferred check is recorded as passed.
- Stage 06 source changes are prepared. Runtime verification awaits the maintainer.

### Initial source inspection

- Inspected a clean dev checkout at `cb0b6b9c631468caf5a55fa93bd78fd2d26db52d`. News main remains `a9991eeda3293b55581df55dffc6d3af2a22d127`. The backend configuration, content module and shared layout match the pinned starter-kit baseline in the inspected paths.
- Main has 12 News-specific controllers in the content module. Article and ArticleCategory searches live in that module. The ten other News resource searches live under `common/models/search`. The legacy WidgetImage controller and its ImageSearch live separately in the widget module.
- Legacy `content/category/index` and `widget/image/index` combine listing and creation. Document has a separate download action. ArticleAttachment and ArticleTag have no standalone legacy content controller. The project RBAC migration provides camelCase resource prefixes and no dedicated widget-image grant.
- Both legacy and current backend global access admit manager and administrator roles for general backend routes. The project migration assigns read grants to the regular user role, whose backend admission remains restricted independently. Existing effective access and role assignments are the starting policy.
- Page remains in the content module. Main differences are controller formatting, a grid layout, and an editor upload route. The current starter-kit Page retains its existing create/index/update/delete workflow, upstream editor upload and CSRF handling.

### Route and permission map

The port uses the controllers, searches, editors, grids and forms from main. Each versioned form uses the original model form name and sends `verlock` separately. Searches use the same class and form names, including `ImageSearch` for widget filters. Paths in the table identify controller prefixes.

| Main route | Dev route | Model / permission prefix | Legacy behavior preserved |
| --- | --- | --- | --- |
| `content/article` | `article` | Article / `article` | Editor, publication and pin flags, date and author/category filters, thumbnail, attachments and tags |
| `content/category` | `article-category` | ArticleCategory / `articleCategory` | Combined list/create, hierarchy, status and parent filter |
| `content/author` | `author` | Author / `author` | Office filter, profile, image and social tab |
| `content/author-social-account` | `author-social-account` | AuthorSocialAccount / `authorSocialAccount` | Related owner context, platform and flags |
| `content/document` | `document` | Document / `document` | Category/office/type filters, files and authorized download |
| `content/document-category` | `document-category` | DocumentCategory / `documentCategory` | Category and office management |
| `content/job-title` | `job-title` | JobTitle / `jobTitle` | Office selections, list and detail |
| `content/office` | `office` | Office / `office` | Details and social tab |
| `content/office-social-account` | `office-social-account` | OfficeSocialAccount / `officeSocialAccount` | Related owner context, platform and flags |
| `content/social-platform` | `social-platform` | SocialPlatform / `socialPlatform` | Code, title, URL and sequence |
| `content/staff` | `staff` | Staff / `staff` | Personnel filters, photo, office/job-title options and social tab |
| `content/staff-social-account` | `staff-social-account` | StaffSocialAccount / `staffSocialAccount` | Related owner context, platform and flags |
| `widget/image` | `widget-image` | WidgetImage / existing backend admission | Combined list/create, image upload, normal delete and cache behavior |
| `content/page` | `content/page` | Starter-kit Page / existing backend admission | Existing Page controller, editor and CRUD |

- General backend admission is unchanged. Guests are directed to sign-in and regular users are denied the News backend even when they hold read grants. Managers and administrators still require the assigned per-action News permission. Download uses `document.view`. WidgetImage and Page continue to use existing manager/administrator admission. No role or permission data changed.
- Removed the legacy module controller maps and redirect controller by maintainer direction. The existing global access rules deny all actions on `content/article` and `content/category` before the manager and administrator allow rule. The old `widget/image` route is absent. News links and submissions use canonical routes, while `content/page` continues to use its starter-kit module. Canonical category and widget-image index POST actions use create permission. Article attachments and tags remain owned by the Article workflow.
- The shared backend controller validates expected versions before mass assignment or AJAX validation. Stale writes produce a conflict. Project grid and detail deletes submit the displayed version. WidgetImage has no synthetic version field. Model transactions still own tag and attachment writes.
- Project upload actions reuse Filekit and existing validation, use the current account's per-resource session list and storage-record metadata, and check the resource action permission and CSRF. The editor uses a separate upload session list. Existing file metadata is retained only for the edited model's current files. After accepting an upload, the model form removes it from the temporary-delete list. Browser verification should check selection, removal, rejected replacement, and failed save. Unaccepted uploads abandoned without using the widget remove action still depend on existing storage maintenance.

### Verification and next-stage handover

- Direct source comparison found no diffs to the starter-kit modules, Stage 05 models, generated bases, foundation, migrations, generator, Stage 03 console, dependency manifests, frontend or API. `git diff --check` passed.
- Updated `tests/backend/functional/ProjectContentCest.php` to expect authenticated HTTP 403 for direct starter-kit article/category access and legacy article writes, and HTTP 404 for the removed widget-image alias. It checks the canonical article and widget-image routes and the existing Page workflow. Stale article tags, untracked upload references and missing-download counter checks remain in the suite. No PHP lint, application commands, or automated tests were executed by the agent. Runtime and browser verification remain pending.
- The maintainer reported passing PHP lint for `backend/config/web.php` and `ProjectContentCest.php`. Codeception stopped in fixture setup with `Table does not exist: widget_menu` before running the tests. A read-only diagnostic confirmed that `yii2-starter-test` uses prefix `t_`, the literal table is absent, and `{{%widget_menu}}` resolves to an existing table.
- The focused rerun disables the shared legacy FixtureHelper for this invocation. Its fixtures also use pre-normalization article columns and replace RBAC with starter-kit-only data. The focused Cest can use the migrated disposable database, its seeded users and project permissions, and the Yii2 module's test transactions. The rerun result remains pending.
- The maintainer's focused run passed backend admission and menu checks, direct starter-kit Article/Category denial, and Page and WidgetImage access. Five tests ran with 15 assertions and two errors. The stale-write test stopped at an assertion method missing from the backend actor. The upload/download test stopped at the stale Tag import in the article form lookup. Stage 06 now uses PHPUnit assertions directly, as existing backend tests do, and resolves Tag through `common\models\project\Tag`. The two affected tests await a rerun using the same environment-configured target and prefix.
- The maintainer reported passing PHP lint for the corrected lookup and test. The focused rerun then stopped at a fatal error while loading the Stage 05 ArticleAttachment model. Its `attributeLabels()` override lacks the `: array` return type declared by its generated parent. Neither remaining functional test has been recorded as passed. A focused correction to the extended domain model requires maintainer approval before editing under the Stage 06 scope.
- The maintainer approved and linted the ArticleAttachment return type correction. The next run reached both article forms and made four assertions, then Yii rejected the literal AJAX URLs before reaching their actions. The Cest now constructs those request URLs with Yii's URL manager so they include the configured entry point and base path, like `amOnRoute()` does for GET requests. Both tests await another rerun.
- The maintainer reported passing lint for `ProjectContentCest.php` and a successful focused rerun with `OK (2 tests, 15 assertions)`. The tests confirm that a legacy write is denied, a stale edit cannot write article tags, an untracked upload reference is rejected, and a missing download leaves the counter unchanged. Together with the first run, all five cases have a reported pass across the two runs. Browser verification of successful upload, document download and widget writes remains pending.
- Stage 07 should retarget only public workflows, preserve slug URLs and layout cache compatibility, and verify documents and counters independently. Stage 08 should retarget published article API queries/serialization and confirm category, attachment and tag output. Existing frontend and API consumers still reference their original models.

Record final route/permission map, actual changes and verification, remaining frontend/API callers, required import and URL adaptations, cache and download compatibility risks. Update master status based on evidence. Do not commit or push implementation changes. Stop after Stage 06; do not start Stage 07 without authorization.
