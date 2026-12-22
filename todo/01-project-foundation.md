# Project Foundation

**Role: WHAT TO IMPLEMENT.** Status: complete.

Master plan: [Starter Kit Migration](starter-kit-migration.md). Dependencies: —.

## Requirements and scope

Compare pinned main, dev and upstream trees; confirm actual baseline SHA and Git ancestry. Inventory relevant differences by KEEP, PORT, GENERATE, REFACTOR, REMOVE, OVERRIDE; include models, migrations, modules, dependencies, API, hosting, tests and theme. Read existing project instructions; leave AGENTS.md, .agents principles and todo/README.md unchanged. Inspect scoped AGENTS files and current generator registration and setup commands. Create concise docs/project index and baseline/override record only for verified facts; preserve current News README as reference until stage 09.

## Implementation checklist

- [x] Inspect current dev and relevant main/upstream source; record findings and exact refs.
- [x] Confirm prerequisites and obtain approval for this stage and any necessary scope changes.
- [x] Implement only the approved scope on dev.
- [x] Update relevant concise project documentation and override records where applicable.
- [x] Perform verification and record evidence; update master status.

## Acceptance criteria

Baseline and source SHA recorded; inventory identifies ownership, dependencies and risks; no unexplained upstream modifications; plans updated with findings.

## Verification plan

Compare file hashes and Git ancestry; verify document links and baseline installation if environment permits.

## Inventory

The first column records the disposition for later stages. News refers to the pinned `main` source and the starter kit refers to the verified upstream baseline. See the [baseline and override record](../docs/project/starter-kit-baseline.md) for the exact refs.

| Disposition | Area | Ownership, dependencies and risks |
| --- | --- | --- |
| KEEP, PORT | Database | The starter kit owns the original DB and RBAC migrations. News owns the widget-image migration, News domain tables, article/category/attachment changes, FK and index additions, seed data, audit backfill, social-column rename, and footer data. Reconcile the existing DB and RBAC history tables before adding project migrations. Preserve FK order, tag and social account uniqueness, and seed/backfill ordering. News added nullable UUID and lock columns to content tables, which require schema reconciliation wherever the generator contract applies. |
| KEEP, GENERATE | Persistence and generator | Upstream provides templates for BaseActiveRecord, BaseQuery, BaseController, AuditBehavior and UuidBehavior. Only MultiModel is present under `common/base` in dev. The generator module exists but console configuration does not register it. `project-persistance.php` checks the `id` PK, audit fields, non-null 36-character UUID, zero-default version/deletion flags, and defines `withDeleted`. `generator.php` excludes identity, article, page, infrastructure, RBAC and starter-kit widget tables and has empty CRUD resource and model group lists. Registration and configuration precede generation. |
| GENERATE, REFACTOR, REMOVE | Models and dependencies | News has generated base models, hand-owned extensions, queries, and search models for articles/tags, authors, offices, staff, documents and social accounts. Generate eligible schema-owned models after schema alignment. Preserve application validation and query scopes. News Composer requires enhanced Gii and uses Mootensai UUID, relation and lock code. Dev Composer and npm manifests and lockfiles match upstream. Adapt legacy callers before retiring legacy dependencies and generated code. |
| PORT, REFACTOR | Business logic | News `common/service` contains ArticleService, DataListService, LayoutService and FileDisplayService. Inspect caller contracts when restoring publication, lookup, layout and file-display behavior. Keep shared behavior available to the public frontend, backend and API. |
| KEEP, PORT | Backend CRUD and navigation | Dev retains upstream content, file, RBAC, system, translation and widget modules. News adds office, staff, author, social account, document, job title and social platform CRUD in the legacy content module. The News sidebar and configuration link to those routes. Moving project CRUD to backend MVC requires coordinated URL and menu updates. |
| KEEP, PORT | RBAC | Dev has the original role/permission migrations. News `m260406_090000_init_content_menu_permissions` adds action-specific content permissions and role inheritance with read-only versus CRUD grants. Verify direct access as well as menu visibility when routes move. |
| KEEP, PORT | Widgets | Dev has the upstream menu, text and carousel widgets. News additionally has a widget-image table/model, RecentArticles and TagCloud with Bootstrap4News view partials. Their data depends on restored article/tag relations and migrated layout settings. |
| PORT | Frontend | News has author, staff and document routes, article slug and attachment routes, sitemap endpoints, app-specific asset/layout configuration and a checked-in `frontend/web/themes/bootstrap4news/` tree. Dev uses upstream frontend assets and views. Verify URLs, layout, feature parity and bundled theme assets together. |
| KEEP, PORT | API | Dev uses the upstream v1 Article and User controllers/resources. Both branches scope article listing and lookup to published records. News Article serialization adds tag titles and slugs and retains category, attachment and self-link fields. Port tag serialization after the shared relation is available. |
| KEEP, REFACTOR | Console | Dev `app/setup` invokes starter-kit `migrate/up` and `rbac-migrate/up`. The project folders are placeholders and have no runner registration. News `db` provides targeted create, drop, migrate and rollback actions. Review the targets and history semantics before extending console setup. Preserve the starter-kit maintenance commands. |
| KEEP, OVERRIDE | Installation and hosting | Dev Makefile and taskctl pipelines provide starter-kit setup, asset builds and tests. Upstream `scripts/hosting/` is present. News `taskctl.hosting.yaml`, hosting docs and alternate entry points document project deployment conventions. Verify deployment paths and upload directory safeguards. The baseline record lists the current storage and CI overrides. |
| KEEP, PORT | Tests | Dev matches upstream Codeception fixtures and coverage, including RBAC, uploads and API. News tests cover additional article query and assignment behavior, content helpers and access control. Port relevant behavior assertions with their owning stages and run suites against isolated data. |

## Progress and verification results

- Completed the branch, remote, ancestry, direct tree, and scoped blob comparisons. News main to dev spans 2,318 changed paths. The completed starter-kit import to pinned dev spans 46. The imported baseline and fetched upstream tip are identical.
- Reviewed the instructions, generator registration and exclusions, console setup, and the project areas above. Added the documentation index and enumerated existing upstream differences. Maintainer approval covered this documentation scope.
- `composer validate --strict` and `make help` passed. An isolated archive with the distributed environment template and existing dependencies booted the console and returned “No help for unknown command” for `generator`, confirming the registration gap.
- Verified the Stage 01 document links and ran `git diff --check`.
- Pending runtime checks include a clean Docker installation, database migrations, and Codeception. The Docker socket was inaccessible from the workspace sandbox. This stage ran no database setup or application suites.
