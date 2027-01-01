# Upload Regression — Implementation Plan

**Status:** Local Apache correction implemented; shared-hosting upload preview still fails. FileKit saveConfig investigation and regression verification pending.
**Target branch:** `dev`. Use `main` as the read-only reference for existing business behavior.

## Objective

Restore reliable file uploads in Yii2 News and prevent recurrence through focused regression tests. Preserve existing workflows, database schema, security rules, and the Starter Kit foundation.

## Required references

- [/AGENTS.md](../../AGENTS.md)
- [Project instructions](../../.agents/project.md)
- [Software engineering principles](../../.agents/se_principle.md)
- [Testing principles](../../.agents/testing_principles.md)
- [Test instructions](../../tests/AGENTS.md)
- [Testing guide](../../tests/README.md)
- [TODO workflow](README.md)

## Scope

| Domain | Upload contract |
| --- | --- |
| WidgetImage | image |
| Article | thumbnail, attachments, Imperavi body images |
| Staff | image |
| Author | image |
| Document | documentFile |

Inspect other upload consumers discovered during the audit. Use Starter Kit user profile and file management uploads as comparison paths; change them only if evidence shows they are affected and the change is within the approved scope.

Preserve the current filekit storage, routes, business limits, access rules, persistence and frontend presentation. Do not introduce dependencies, schema changes, new test suites, universal upload controllers or unnecessary services. Obtain approval for any required scope expansion or unavoidable upstream modifications, and document the latter as required by project instructions.

## Stage 01 — Upload audit

- [x] Inspect current branch, relevant source, existing tests, fixtures, suite configs and applicable generator ownership boundaries.
- [x] Compare relevant upload contracts with main, including create/update/delete workflows.
- [x] Inventory views, JS assets, routes, RBAC, CSRF, validators, session handling, storage aliases, filesystem permissions, FileStorageItem logging, metadata mapping, persistence and frontend URL construction.
- [x] Inspect ProjectContentController, UploadBehavior, UploadRules, filekit implementation/version and UploadHelper. Verify actual filekit request/response and session contracts, rather than assuming them.
- [x] Investigate candidate issues: CSRF token transmission, pending upload metadata and WidgetImage update verlock (confirm model inheritance and form contract). These are hypotheses, not established causes.
- [x] Establish where the reported failure occurs (upload request, form save or image rendering); request focused maintainer evidence if needed. Separate deployment/environment failures from application and test-harness failures.
- [x] Record affected paths, existing coverage, reproduction evidence and proposed minimal fix.

## Stage 02 — Regression testing

- [x] Extend existing tests before adding new files; follow current naming and suite conventions. Reuse UploadHelper and existing fixtures where appropriate.
- [x] Establish dedicated TEST_DB_* connection and test-owned isolated filesystem storage before any writes. Preserve existing identity/session configuration; clean up test-owned files and database state even on failures. Do not use application dummy data or external network.
- [ ] Add the smallest regression test that reproduces each confirmed failure. Request maintainer execution before fixing where practical; record actual baseline results.
- [ ] Use common unit suite for validation and real database-backed integration coverage; backend functional suite for multipart request, response, permissions, form submission and persisted state; frontend functional suite for application-generated image references and display behavior as applicable.
- [ ] Verify browser-dependent widget and Imperavi behavior with existing JavaScript-capable acceptance infrastructure if available; otherwise document manual browser verification. Do not add a browser dependency without approval.

## Stage 03 — Upload fix

- [ ] Apply the smallest evidence-based fix in the owning application layer. Prefer existing Starter Kit, Yii2 and filekit mechanisms.
- [ ] Preserve generated base models, existing routes, file limits, CSRF, RBAC, session ownership, audit and locking contracts.
- [ ] Ensure canonical server-side metadata is used and invalid or unauthorized requests cannot alter stored state.
- [ ] Preserve existing files and metadata on failed saves or stale updates; handle replacement and deletion according to the established lifecycle, including soft delete/restore where supported.
- [ ] Do not change tests merely to hide failures or bypass security. Document any unavoidable upstream change.

## Stage 04 — Domain verification

- [ ] WidgetImage: upload, create, update/replace, retain existing image and applicable removal behavior.
- [ ] Article: thumbnail, attachment and Imperavi upload; create/update; related-record persistence and rollback; verify image display.
- [ ] Staff and Author: upload, save, replace and retain photos.
- [ ] Document: upload, save, replace and download according to existing permissions.
- [ ] Verify comparison paths and any additional affected consumers identified in Stage 01.
- [ ] Verify actual file existence/content and canonical persisted metadata, not only HTTP success. Verify frontend references and actual HTTP image delivery through the appropriate test or manual environment.

## Stage 05 — Regression verification

- [ ] Cover relevant valid, invalid and boundary file inputs (extension, MIME, size, unsafe filenames) without duplicating existing tests.
- [ ] Cover applicable guest, unauthorized and authorized requests, methods, CSRF, forged metadata and cross-session upload attempts.
- [ ] Cover unchanged state after rejection, failed persistence/rollback and stale updates; cover shared create/update/delete/restore, audit and UUID behavior where affected and applicable. Exercise concurrency only when locking guarantees are claimed.
- [ ] Verify test isolation and cleanup, including filesystem effects outside database transactions.
- [ ] Provide focused syntax/test commands and related suite commands from actual checkout and tests/README.md for maintainer execution. Do not execute application commands, lint, migrations, tests, builds or deployment as an agent.
- [ ] Record actual results, distinguish infrastructure blockers from application failures, and update relevant documentation only if usage changes.
- [ ] Review final diff; leave unrelated files untouched. Do not commit or push implementation changes.


## Shared-hosting follow-up — FileKit storage visibility

### Observed evidence

- On batuphatbarat.web.id (LiteSpeed, PHP 8.4 handler), the source symlink and the updated source .htaccess are present. New WidgetImage previews fail before the form is saved; the image GET returns HTTP 404. Seeded images have appeared in the browser, including cached responses.
- The widget reports a completed upload with a canonical base URL, a path under project/widget-image/1/, image/jpeg and size 62774 bytes. The maintainer confirmed a matching t_file_storage_item record. This establishes metadata persistence, not continued physical file existence or HTTP readability. The maintainer reported that the expected nested directory/file was not found through File Manager.
- The working comparison installation smanmba.sch.id uses the older League Flysystem Adapter Local API (1.x) and PHP 8.1 handler. Its source directory has no .htaccess. Do not copy its less restrictive configuration or downgrade dependencies.
- Current Yii2 News and esnanta/yii2-starter-kit use identical LocalFlysystemBuilder and Filesystem compatibility shim implementations, with FileKit 2.2.0, Flysystem 3.36.0 and flysystem-local 3.35.3 in composer.lock.
- Directory/file visibility is a plausible hypothesis, not a confirmed hosting root cause. Local Apache AH00670/403 and hosting LiteSpeed 404 must be evaluated separately. No terminal access is currently available on hosting.

### Approved approach

Prefer FileKit UploadAction configuration over changing or adding a filesystem builder. The proposed project-owned change is confined to the shared action configuration in backend/controllers/ProjectContentController.php, subject to verification of the installed package contract:

```php
'saveConfig' => [
    'visibility' => 'public',
    'directory_visibility' => 'public',
],
```

- [ ] Inspect the exact locked/installed FileKit 2.2.0 UploadAction and Storage::save implementation, the existing Filesystem compatibility shim, and Flysystem 3.36.0 / local adapter 3.35.3. Confirm the property exists and that both keys reach the actual write operation without being overwritten. Check adapter directory creation, default file mode, umask and pre-existing ancestor behavior. Do not assume the proposed snippet is supported or sufficient.
- [ ] Confirm the physical upload root, existence of the logged path, ancestor traversal permissions, file permissions/ownership and HTTP response using available cPanel File Manager, phpMyAdmin and browser Network tools. Use a disposable known-good image in the same subtree for comparison if needed. Never expose credentials, session cookies or CSRF tokens. Record missing evidence explicitly.
- [ ] Determine whether the visibility policy is appropriate for each affected upload field. Shared configuration also affects Article attachments and Document files; do not broaden intended public access or bypass download authorization. If necessary scope options to image actions only and report any remaining document issue. Preserve existing storage security restrictions.
- [ ] Extend the existing ProjectContentCest multipart upload test (and relevant WidgetImage coverage if needed) with assertions for newly created file and nested directory accessibility/visibility, using isolated temporary storage and verified dedicated test DB. Exercise the actual action-to-storage path, including writeStream compatibility. Use controlled permission/umask assumptions on POSIX and restore modified state; avoid brittle platform-dependent assertions. Assert actual persisted bytes and canonical metadata as before.
- [ ] Obtain a baseline from maintainer execution where practical. If the installed contract and evidence support the proposed correction, add only the necessary saveConfig options in the appropriate project-owned action configuration. If the options are unsupported, the file is absent for another reason, or visibility does not explain the failure, stop and report findings and alternatives for approval rather than inventing a builder or silently changing storage behavior.
- [ ] Preserve common/components/filesystem/LocalFlysystemBuilder.php, common/components/filesystem/Filesystem.php, common/config/base.php, common/config/bootstrap.php, composer.json, composer.lock, deploy.sh and existing .htaccess security protections. Do not add PublicLocalFlysystemBuilder (including under project/), change vendor code, downgrade Flysystem, or modify database schema.
- [ ] Existing directories and files may retain their original modes. If proven necessary, propose a narrowly scoped, non-destructive remediation for affected public paths, with maintainer approval and cPanel-compatible instructions. No recursive blanket chmod, 0777, manual database path rewrites or weakening symlink/executable restrictions.
- [ ] Verify fresh WidgetImage preview before Create, then save/update and frontend display. Verify Article thumbnail and Imperavi, Staff and Author photos, and applicable attachment/document behavior. Confirm actual HTTP GET 200, correct image Content-Type and image bytes on hosting with browser cache disabled, and retain security rejection checks. Compare local Apache and hosting LiteSpeed independently.
- [ ] Record actual test results and hosting verification in this plan. Provide maintainer commands according to tests/README.md and project execution policy. If runtime evidence is missing, leave verification pending.

**Completion criterion:** the relevant regression passes and a newly uploaded image is physically present and displayed from its canonical URL on the affected hosting, before and after form save, with existing authorization and storage restrictions preserved. A passing Codeception test alone does not establish LiteSpeed HTTP delivery.

## Acceptance criteria

- Valid uploads and form saves succeed for affected domains; correct metadata and physical files persist and images are accessible where intended.
- Existing files survive unrelated edits and failed writes; replacement/removal follows existing business rules.
- Invalid and unauthorized uploads are rejected without unintended persistent changes.
- Regression tests reproduce confirmed bugs where practical and pass after fixes, with relevant suites verified by the maintainer.
- Browser-dependent behavior is verified or explicitly recorded as pending; no unsupported claim of successful verification.
- No unapproved schema, dependency, security, workflow or upstream changes.

## Progress and verification record

| Stage | Status | Evidence |
| --- | --- | --- |
| 01 | Complete | Compared `dev` with local `main` (`a9991eed`). Browser evidence and matching Apache logs locate the regression at static image delivery. |
| 02 | Multipart baseline passed, targeted regression pending | The maintainer verified the RBAC fixture correction with ProjectContentCest. The new Article thumbnail upload-and-save case passed (1 test, 13 assertions). A targeted regression still needs a reproduced failure. |
| 03 | Apache configuration updated; hosting follow-up pending | Disabled per-directory rewriting for the static upload subtree. Shared hosting still returns 404 for newly uploaded images; investigate the approved saveConfig approach below. |
| 04 | Pending | No runtime verification. |
| 05 | Existing baseline passed | UploadRulesTest passed (13 tests, 16 assertions). ProjectContentCest passed after the fixture correction (5 tests, 30 assertions). The separately run Article thumbnail baseline passed (1 test, 13 assertions). Browser and end-to-end upload verification remain pending. |

Record commands, actual outcomes, blockers and remaining checks here as work proceeds. Keep implementation completion separate from verification completion.

### Stage 01 findings

The checkout was on `dev` with a clean working tree at the start. The source comparison used local `main` as a read-only reference.

| Consumer | Current upload route and limit | Save, delete and display contract |
| --- | --- | --- |
| WidgetImage | `widget-image/upload-image`; image validation with no explicit action size cap | Create through the index form, update by ID and hard-delete by POST. Maps `type` to `mime_type` and stores path, base URL and size. Single-file behavior handles replacement and removal, and the model invalidates the widget cache. |
| Article | `article/upload-image` at 500,000 bytes, `article/upload` at 1,000,000 bytes per attachment with up to two per form, and `article/upload-imperavi` with no explicit action size cap | Thumbnail uses the thumbnail path and base URL columns. Attachment metadata is persisted in related records in the article transaction, with removal via soft delete. Imperavi inserts a URL into the article body. Public article routes check publication for attachment downloads. |
| Staff and Author | `staff/upload-image` and `author/upload-image` at 5,000,000 bytes | Single-file metadata maps to the photo columns. Update checks the version, row soft deletion retains the file, and profile views resolve the stored photo URL with a fallback. |
| Document | `document/upload` at 5,000,000 bytes | Stores path, base URL, MIME type, size and display name. Update checks the version and soft deletion retains the file. Backend download uses record view access, and the frontend checks visibility. |

- On `main`, the five forms sent ordinary uploads to `file/storage/upload` with form-side limits where configured. Article body images used `file/storage/upload-imperavi`. Legacy controllers loaded and saved the forms through their own CRUD handlers and called model deletion on POST. WidgetImage already created through index and updated by ID. On `dev`, project controllers own the form-specific upload endpoints, expected-version checks for versioned records and per-user pending uploads. Project-owned forms, canonical models and controllers are the extension points. Schema-owned bases under `common/models/project/base/` are generator-owned.
- Installed and locked filekit 2.2.0 uses the widget-generated `fileparam` for multipart input. Blueimp serializes the parent form and expects a JSON `files` array. Filekit adds hidden metadata inputs and a pending-file DELETE link. Imperavi sends multipart field `file` using native XHR and consumes the single response object's `filelink`. The installed Redactor code appends the configured `uploadImageFields` to FormData.
- Project routes require POST for uploads and DELETE for pending removal. Backend admission and per-domain create/update RBAC apply, with record context on update. WidgetImage uses manager/administrator admission. CSRF is enabled on the project upload actions. Blueimp can transmit the form token and Yii adds the CSRF header to same-origin jQuery requests, including pending removal. Article Imperavi explicitly passes the token in its options. These are source contracts. Browser transmission, asset loading and session cookies still need to be observed on the failing deployment.
- Filekit writes to `fileStorage` under `@storage/web/source`, using `project/<controller>` for project uploads. Public URLs use `@storageUrl/source`, derived from storage host and base URL configuration. The log behavior writes `FileStorageItem` with storage-derived MIME and size, and removes the log entry on file deletion. Source and cache directories exist in this checkout. Effective web-worker permissions, upload limits, storage host routing and HTTP delivery remain unverified.
- Filekit records pending paths in the PHP session. Project keys include user ID and controller, with a separate editor key. Form saves strip raw storage-column submissions and normalize new paths against the pending list and log row. The display name comes from the submitted widget metadata with filename checks. Existing paths use loaded metadata, and successful saves consume accepted paths. This identifies distinct save-time failure points if an upload returns success but the subsequent form rejects it. The project behavior maps single-file input before validation and defers obsolete-file cleanup until commit when a transaction exists. Versioned soft deletion retains referenced files for restore.
- The WidgetImage base extends Yii ActiveRecord directly. Its update form omits `verlock` consistently with the controller guard. Adding a lock field is unsupported by the current contract. Image rules enforce extension and detected MIME. Attachment rules use an extension allow-list. Several image forms and Imperavi also apply client-side format filters narrower than the server image allow-list, which matters if file selection produces no request.
- Comparison consumers include backend and frontend avatar uploads, file storage uploads, Page Imperavi, carousel item images, and the elFinder connector. Page and carousel still use file storage module actions, and elFinder uses its own policy. The audit found no runtime evidence requiring changes to these paths.

### Coverage and reproduction status

- `UploadRulesTest` covers allow-lists and executable-name checks. `ProjectDomainTest` covers article related-record rollback, thumbnail rollback using temporary storage, and WidgetImage cache invalidation. `ProjectContentCest` covers admission, disabled legacy routes, stale article update, WidgetImage page access and untracked thumbnail submission. Frontend portal, staff presentation and attachment download tests cover display or download with existing records and fixtures.
- Avatar and storage upload Cests exercise multipart comparison paths. `UploadHelper` restores integer `$_FILES` fields after Codeception connector serialization, resets Yii's uploaded-file cache and cleans up temporary inputs. These tests do not establish the project widget upload-to-save sequence. The functional configuration disables request CSRF, and the existing PhpBrowser acceptance suites do not execute JavaScript. Browser widget and Imperavi checks require manual reproduction.
- Test configuration reads `TEST_DB_*` and inherits application file storage. Existing comparison upload Cests clean up after writing to the inherited storage root. Any new multipart persistence regression needs a verified dedicated database and a test-owned storage root before writes, with normal identity/session behavior preserved.
- No failing request, form response or image delivery result was supplied. Reproduce with a small known-good PNG in the affected form using a test record. In browser DevTools, preserve the Network log across upload, Save and the eventual image GET. Record the domain and create/update mode, first failing request URL, method, status and sanitized response, visible form error, and the image GET status if Save succeeds. Redact cookies and token values. If the file never produces a request, record its extension/size and the browser error.
- Use the first failing step to choose the smallest change. A rejected upload needs its response and browser request evidence. A successful upload followed by a rejected save needs session continuity and the matching storage log checked. A successful save followed by a broken image needs the persisted URL, file existence and storage HTTP response checked. The reported failure is still unconfirmed, so no production fix or regression test was added.
- Maintainer ran the baseline locally. `php vendor/bin/codecept run -c tests/common unit UploadRulesTest.php` passed with 13 tests and 16 assertions. `php -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional ProjectContentCest.php` stopped in `ActiveFixture.php` at `Table does not exist: {{%widget_menu}}` before functional assertions. The maintainer confirmed that `yii2_news_test` had not been migrated. This is a test setup blocker. Browser reproduction remains pending.
- The test database setup used the local test console command `php tests/bin/yii project/migrate`. The target was `yii2_news_test`. The agent did not execute migrations or tests.

- The maintainer applied 28 database and seed migrations, 3 Starter Kit RBAC migrations and 1 project RBAC migration locally. The backend rerun passed two cases and failed three at the expected 200 responses for Article index, update and create (actual 403). This prevented the untracked upload case from reaching its POST.
- FixtureHelper reloads RBAC items and edges from fixture data, replacing migrated RBAC rows. The fixtures contained Starter Kit roles but lacked the relevant project permissions from `m260406_090000_init_content_menu_permissions`. The fixture correction adds Article index, create and update and Document view, which the same Cest exercises after the Article checks. The existing role inheritance gives the same effective access as the migration for those permissions. Application authorization and test assertions were kept intact. The maintainer reran the local Cest after this correction. All 5 tests passed with 30 assertions, including rejection of untracked upload metadata and the unchanged counter on a missing document download. This baseline does not exercise a successful multipart upload through form save and image delivery.

### Stage 02 baseline

- Maintainer ran the local `ProjectDomainTest.php` thumbnail rollback case. It passed with 1 test and 10 assertions. The previous file, replacement file and rolled-back database state were asserted by that test.
- Added an Article thumbnail baseline to the existing `ProjectContentCest.php`. It uses the form's file input name, the existing multipart helper and the same authenticated session for upload and save. It checks file bytes, storage log MIME and size, and persisted path and canonical base URL. The storage instance points at a unique temporary directory and is restored in `finally`. The existing Yii2 functional transaction rolls back database writes. Before running, confirm the effective local `TEST_DB_*` connection still points to the dedicated `yii2_news_test` database.
- The maintainer ran the new case locally with `php -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional ProjectContentCest.php --filter uploadedThumbnailIsStoredAndCanBeSavedWithAnArticle`. It passed with 1 test and 13 assertions. The functional suite does not verify browser JavaScript, CSRF transmission or HTTP image delivery. The browser failure was subsequently reproduced and traced to Apache static file delivery.

### Browser reproduction and local Apache diagnosis

- The maintainer reproduced broken previews for Article body images and thumbnails on the create form and for WidgetImage. The attachment entry appeared as a generic file icon and filename, which does not verify download delivery.
- Apache logged HTTP 200 for the Imperavi upload POST and HTTP 403 for the subsequent GET of its generated image. Article and WidgetImage image GETs under `/storage/source/project/` correlate with Apache `AH00670`. The local `/storage` alias points to `storage/web`, whose parent rewrite configuration remains active while the vhost's `storage/web/source` block disables following symlinks. Yii's default parsing with strict parsing disabled has already resolved the backend route.
- Proposed minimal correction in the local vhost is `RewriteEngine Off` in the existing `storage/web/source` directory block. Preserve its static-only directives and executable-file deny rules. The directory mode observed from the agent account alone does not establish a web-server filesystem permission failure. Verify the same image GET changes from 403 to 200 with an image Content-Type after the maintainer validates and reloads Apache, then verify new previews and persisted images in the browser. The local vhost has not been modified.

- Implemented the Apache fix in the local vhost template and in the tracked source `.htaccess` used by hosting deployments. Synchronized the hosting source template. Static-only restrictions remain in place. The hosting deployment still needs to follow its existing source symlink and route through the parent storage rules. The live vhost and deployed hosting configuration have not been changed or verified.

### Shared-hosting follow-up status

- Approved investigation and minimal saveConfig approach documented; no application implementation or new tests yet. Hosting root cause and package option forwarding remain unverified.
