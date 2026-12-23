# Execute Stage 06 — Backend Integration

**Role: WHAT TO DO NEXT.**

Execute only [06-backend-integration.md](06-backend-integration.md). The plan is authoritative for scope, requirements and acceptance criteria.

## 1. Inspect and prepare

Read /.agents/project.md and its required references, the master plan, Stage 05 results and handover, and the Stage 06 plan. Work on dev; use main as the functional reference and preserve the starter-kit baseline.

Confirm actual Stage 05 verification or explicit maintainer deferral before activating project backend workflows. Do not assume pending tests passed. Inspect legacy controllers, searches, views, shared helpers, RBAC, routes and current backend configuration. Record the resource, route, permission and form/search mapping, including Page and WidgetImage. Ask approval only for necessary changes outside the approved scope or effective access policy changes.

## 2. Integrate backend MVC

Port required News controllers, search models and views into standard backend MVC locations using common/models/project. Preserve custom workflows, forms, editors, filters, uploads, downloads and related resources. Reuse existing helpers and shared foundation, including common/behaviors/UploadBehavior. Keep generated base models and original starter-kit models unchanged.

Follow the plan's version and permission contracts. Validate submitted verlock separately, handle stale conflicts, preserve omitted versus empty fields, and use existing native persistence and model transactions. Do not duplicate domain writes. Keep ordinary WidgetImage behavior and authorized document download/counter semantics.

Integrate sidebar, breadcrumbs and links with actual permissions. Preserve original backend/modules/content source and compatible Page and unrelated modules. Disable or safely forward incompatible Article/Category routes, including direct writes; hiding menus alone is insufficient. Preserve existing RBAC permission identities and assignments and do not broaden global access without approval.

Use generator scaffolding only if justified for missing files; maintainer executes reviewed targeted previews and interactive writes. Do not use force. Do not change schema, dependencies, generator foundation, frontend or API.

## 3. Verify with the maintainer

Follow project.md execution policy. Inspect source and Git directly. Prepare focused tests and concise actual PHP lint and Codeception commands for the maintainer on the disposable database. Do not execute application commands or tests yourself.

Prioritize permission and direct-route checks, stale edits, CRUD and related writes, upload/download, WidgetImage and relevant starter-kit regressions. Analyze reported results and request only necessary reruns. Do not mark pending checks as passed.

## 4. Record results and stop

Update the Stage 06 plan, checklist, route/permission map, actual verification results and master status. Document necessary upstream overrides and actual project behavior. Record frontend/API handover and unresolved risks.

Report implementation completion separately from runtime verification. Do not commit or push. Do not modify main. Stop after Stage 06; do not execute Stage 07.
