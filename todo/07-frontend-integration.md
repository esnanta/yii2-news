# Frontend Integration

**Role: WHAT TO IMPLEMENT.** Status: implemented / focused tests passed / browser verification pending.

Master plan: [Starter Kit Migration](starter-kit-migration.md). Dependencies: 05, 06.

## 1. Prerequisites and scope

Stage 05 is complete. Stage 06 source integration and all five focused functional cases have reported passes; successful upload, download and widget writes still await manual browser verification. The maintainer directs that browser verification be performed later. It is not a Stage 07 implementation gate; retain its actual pending status. Do not mark it passed or close Stage 06 automatically.

Use News main as the primary functional and visual source, current dev as the implementation baseline, and the imported starter kit as the preservation/security reference. Inspect current refs and working tree before edits. Planning review used main `a9991eeda3293b55581df55dffc6d3af2a22d127`, dev `67b7f4e3889066999aa5771c75436b3194931ff8` and starter-kit baseline `51008f1cd926b17740f36a46744fab06bbc50a58`. Obtain stage implementation approval and approval for scope exceptions.

Port the existing public portal, not a new design or generated CRUD. Keep Bootstrap4News visually equivalent and preserve public URLs, content, filters, pagination, metadata and user workflows. Use canonical `common/models/project` models for News resources; retain compatible starter-kit Page, User, KeyStorageItem and other unrelated models. Preserve original starter-kit files wherever practical; adapt conflicting active frontend callers in place. No duplicate public controllers or unnecessary compatibility abstractions.

## 2. Implementation

### 2.1. Inventory and placement

Inspect main and dev frontend controllers, searches, services, widgets, asset bundles, theme, URL/cache configuration, user module and tests. Record route/action/model mapping and any security or dependency conflicts.

- Port Article, Author, Staff and Document public workflows to `frontend/controllers`; adapt Site and Page only as needed. Use `frontend/models/search` for frontend-specific searches, preserving existing form names and query parameters. Do not import backend search classes merely for convenience.
- Port required ArticleService and LayoutService into `common/service`; reuse existing DataListService and FileDisplayService where compatible. Inspect callers before modifying shared helpers.
- Port Bootstrap4news asset bundle and the existing `frontend/web/themes/bootstrap4news/` tree from main, including required static assets, layouts, partials and user views. Configure Yii theme pathMap/basePath/baseUrl in frontend config. Keep compatible upstream fallback views and security fixes; avoid wholesale replacement of unrelated configuration.
- Review actual theme references, widgets, translations and dependencies; reuse installed packages. Report missing packages/assets and obtain approval before dependency changes. No generator invocation unless a concrete missing scaffold warrants approval.

### 2.2. Public routes and articles

Preserve main URL manager rules and precedence, including page/<slug>, article/index, article/attachment-download, article/<slug>, sitemap.xml, sitemap.txt and sitemap.xml.gz, plus existing author/staff/document routes and query parameters. Verify actual sitemap implementation and dependencies before activation. Preserve subdirectory/base URL behavior without hardcoded deployment paths.

Preserve Article index page size 8, archive limit 12 months, published_at descending order, legacy tag/cat query parameters and search form filters. Port homepage featured/pinned/recent content, archive/category/tag usage and related article behavior from main. Use published scopes (status 1, publication boundary, nondeleted); draft 2 and status 0 must not leak. Inspect aliases, manual joins, related category/author/tag/attachment visibility and prefix portability. Preserve datetime wall-clock semantics and existing PHP/MySQL timezone conventions; no timestamp migration.

Article detail must use canonical slug lookup and retain atomic single view_count increment per successful view; avoid double increments, audit/version changes or unrelated writes. Preserve upstream safe view selection (including Page), reject traversal and unsafe template names, and verify missing/custom view behavior. Do not copy main's unrestricted render selection.

Attachment download must require a nondeleted attachment belonging to a currently published article, validate storage path and readable file, preserve filename and response behavior, and return controlled not-found for invalid/missing/restricted files. Review direct storage URLs and theme links for bypasses; report any storage/deployment-level limitation requiring separate approval.

### 2.3. Author, staff and documents

Port public Author index/view and category-filtered published article list (legacy page size 6), profile images and visible social links. Handle missing category/related data safely. Main contains author create/update/delete and POST mutation in actionView; do not activate these legacy administrative paths in frontend. Backend Stage 06 owns content administration. Likewise do not expose unused theme CRUD forms or new public mutations. Record this deliberate security adaptation.

Port Staff index/view, job-title filters and visible social accounts. Enforce active staff visibility consistently on list and direct detail, excluding soft-deleted staff and related records. Preserve profile URLs and appearance; report any legacy visibility discrepancy.

Port Document index/view/preview/download. Preserve public listing of visible documents and main's authenticated access to nonpublic documents unless maintainer approves a policy change; guests must not access nonpublic documents through direct endpoints. Exclude deleted records for everyone. Use project Document::getStorageFilePath(), validate readable files and safe paths, preserve filename/MIME and inline preview, and increment view/download counters once for the respective successful operations (preview does not increment download_count). Invalid or denied requests must not increment counters. Use alias-aware queries, never hardcode t_ prefixes. Review direct storage access and document links for bypasses; do not broaden access.

**Approved presentation exception.** The Document index uses the built-in Yii GridView with the existing search model, data provider, query parameters, sorting and pagination. Keep the search form and use a responsive Bootstrap4News table for row number, linked title, category, size, download count, and detail and download actions. The detail card places document metadata above its preview and keeps the existing download action and public URLs. The old listing partial may be removed once its callers are gone.

### 2.4. Layout, theme and shared features

Preserve main header/footer, navigation, category menus, office information, visible social links, logo/hero WidgetImage keys, metadata, text blocks, search, pagination and responsive layout. Retain existing key-storage settings and seeded footer content. Use project Office, OfficeSocialAccount, ArticleCategory and WidgetImage; keep starter-kit Page and KeyStorageItem. Review LayoutService metadata cache keys and actual key-storage invalidation callers, frontendCache and WidgetImage cache invalidation across backend/frontend. Make only necessary shared integration changes; obtain approval for protected upstream/foundation or backend changes.

Retain existing user login/registration/reset/profile, maintenance, error handling, contact and authentication configuration/security. Inspect themed user views and asset dependencies; do not restore insecure legacy upload or view handling. Keep upstream avatar upload and other security fixes. Preserve encoding, safe URL handling, CSRF and HTML sanitization contracts. No redesign, new content management UI, new storage subsystem or unrelated refactor.

## 3. Implementation checklist

- [x] Inspect exact refs and inventory routes, source files, assets, dependencies and security differences.
- [x] Confirm implementation approval and record necessary scope decisions.
- [x] Port theme/assets and minimal frontend configuration.
- [x] Integrate public controllers, searches and shared services with canonical models.
- [x] Preserve routes, slug/filter/pagination, sitemap, metadata, menus and cache behavior.
- [x] Enforce visibility, safe rendering, read-only public workflows and authorized file access.
- [x] Preserve counters and verify storage/path/prefix compatibility.
- [x] Add or adapt focused frontend tests; preserve relevant upstream regression coverage.
- [x] Provide maintainer verification commands and record actual results and pending browser checks.
- [x] Document actual upstream overrides, API/deployment handover and master status.

## 4. Acceptance criteria

Public portal retains the Bootstrap4News style and public URL/query contracts, including the approved Document presentation change; canonical project models drive News content. Published/active/visible rules apply to lists, direct URLs, related records and downloads. No frontend administrative write paths are activated. Counters, cache invalidation, theme assets, metadata, navigation and compatible user/Page workflows function correctly. No unapproved schema, dependency, foundation, generated base, backend or API changes. Actual verification and remaining checks are recorded separately.

## 5. Verification plan

Follow `/.agents/project.md` execution policy. Agent performs source inspection, Git checks and test implementation; maintainer runs PHP lint, Yii commands, builds and tests on a disposable prepared database. Inspect actual Codeception configuration and fixture compatibility with normalized schema and configurable prefixes; avoid destructive legacy fixtures or parallel shared-database tests. Request only relevant commands and reuse valid evidence.

Prioritize focused frontend functional tests for home, article slug/list/search/tag/category/archive, publication boundary and deleted records, safe Article/Page view fallback, attachment authorization/missing files, author/staff visibility and forbidden mutations, document guest/authenticated visibility, preview/download and counters, sitemap and existing login/registration/avatar regressions as relevant. Verify valid and invalid requests and counter deltas. Inspect existing ArticleCest, AttachmentDownloadCest, ContentViewFallbackCest and AvatarUploadCest before adapting them.

Manual browser checks: compare main and dev home/article/list/profile/document layouts at desktop/mobile, navigation, assets, logos, footer, metadata, downloads and cache refresh after backend changes. Use actual screenshots if available; do not claim visual equivalence without evidence. Record any unavailable browser checks as pending. Stage 06 browser verification remains separate.

## 6. Allowed changes and exclusions

Expected scope: frontend controllers/searches/views/theme/assets/config, necessary project-owned shared services/helpers, focused frontend tests, concise docs/project records and stage/master status. Preserve original starter-kit source where practical. Obtain approval before changes to backend, API, generated models, shared generator foundation, schema/migrations, dependencies, build/deployment infrastructure or unrelated upstream files. No Stage 08 implementation, commit or push by Codex.

## 7. Progress and handover

### Implementation on dev

- Started from local dev `9e2d1dbc3d052d8efcc8a99b47e934f8cb9378e1`, using News main `a9991eeda3293b55581df55dffc6d3af2a22d127` and the imported starter kit `51008f1cd926b17740f36a46744fab06bbc50a58` as references.
- Bootstrap4News serves the public layouts and News views. The theme registers the installed Yii Bootstrap 4 and jQuery assets, retaining the themed icons and sliders. Authentication, profile, contact, and error forms use compatible starter-kit views. Article sharing uses links in place of the unavailable social widget dependency. The sitemap counts entries as it generates them so the text endpoint can run without an initialized XML DOM.
- Article index, slug and attachment routes retain their existing URL precedence and query parameters. Project records drive the homepage, tag cloud, archive, public attachments, author posts and sitemap. The Article and Page controllers check template names and fall back if a view is missing. Public author routes are read-only. Staff direct visits and listings use the same active scope.
- Documents use the approved responsive GridView and revised detail card. The existing URL manager continues to serve the list, detail, preview and download routes. Guests can access only public, nondeleted records. Signed-in users may open nonpublic records. Private Office previews retain the download action and omit the third-party embed. The unused listing partial was removed after checking references.
- The metadata layout reads editable settings from key storage without a second persistent cache. Logos and office socials are read from active project records. Browser checks still need to confirm metadata and branding updates across the two apps.

### Route map

| Public URL | Source |
| --- | --- |
| `/`, `/site/contact` | Bootstrap4News homepage and starter-kit ContactForm |
| `/article/index`, `/article/<slug>`, `/article/attachment-download?id=...` | Project Article, ArticleTag, ArticleAttachment and ArticleCategory |
| `/author/index`, `/author/view?id=...` with optional `cat` | Project Author and published articles |
| `/staff/index`, `/staff/view?id=...` | Active project Staff, JobTitle and visible socials |
| `/document/index`, `/document/{view,preview,download}?id=...` | Project Document and DocumentCategory |
| `/page/<slug>`, `/user/...` | Starter-kit Page and User workflows |
| `/sitemap.xml`, `/sitemap.txt`, `/sitemap.xml.gz` | Published project Article and starter-kit Page |

### Verification status

- Source inspection and `git diff --check` passed. All 1,730 theme static assets matched the Git blobs in main. Git comparison confirmed no changes to backend, API, common models, foundation, migrations, or dependency manifests.
- The first maintainer run reported no syntax errors in the requested files and one redundant import warning in the article detail view. On the disposable prefixed test database, `ProjectPortalCest` reported 3 errors and 19 assertions. The article list reached HTTP 200 and excluded the draft, future and deleted fixtures. Article detail hit the import warning, the Document search registered validators as behaviors, and the staff test fixture omitted the required initials. These three causes were corrected in source. The first run stopped before the fallback and avatar suites.
- On rerun, the maintainer reported clean lint for the article detail view, DocumentSearch and ProjectPortalCest. Codeception 5.3.7 passed all 11 focused tests with 129 assertions on `yii2-starter-test` with the `t_` prefix and the legacy FixtureHelper disabled.

| Focused suite | Tests | Assertions |
| --- | ---: | ---: |
| ProjectPortalCest | 3 | 69 |
| ContentViewFallbackCest | 4 | 24 |
| AvatarUploadCest | 4 | 36 | `ProjectPortalCest` uses scenario-owned project records and checks the public layout, article visibility, attachment guards, sitemap, author/staff routes, and Document list, visibility and counters. `ContentViewFallbackCest` now creates project Article rows with normalized timestamps. The legacy shared fixture loader still assumes the old schema and unprefixed tables, so the focused command disables it. The existing avatar security cases can run without that fixture loader using seeded users.
- Desktop/mobile comparison, external search and sharing, preview of real PDFs/images/public HTTPS Office documents, avatar/profile workflows, and cross-app metadata and logo refresh await maintainer browser verification. Stage 06 retains its separate pending browser checks.
- Stage 08 should use the same project visibility rules when adapting API resources. Stage 09 should verify the web server's direct storage URLs for nonpublic attachments and documents. Frontend controllers enforce access for the application endpoints. A publicly exposed storage path can bypass them, and web-server policy was outside Stage 07.
