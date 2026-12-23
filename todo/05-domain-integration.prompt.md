# Execute Stage 05 — Domain Integration

**Role: WHAT TO DO NEXT.**

Execute only [05-domain-integration.md](05-domain-integration.md). The plan is authoritative for scope, requirements and acceptance criteria.

## 1. Inspect and prepare

Read /.agents/project.md and its required references, the master plan, Stage 04 results and handover, and the Stage 05 plan. Work on dev; use main as the functional reference. Stage 04 is complete; do not regenerate models or reopen earlier stages merely because legacy upgrade verification is deferred.

Inspect the legacy domain models, queries, relevant shared helpers and their actual callers. Compare them with the generated project models and existing persistence foundation. Record model-by-model responsibilities, compatibility conflicts and intended destinations in the plan. Ask for approval only for necessary scope changes.

## 2. Port domain behavior

Implement the approved scope in common/models/project extended models and queries, plus necessary project-owned shared code. Follow the Stage 04 handover and preserve behavior from main.

Keep generated base files, original starter-kit models, persistence foundation, migrations, generator and Stage 03 console integration unchanged. Use existing parent rules and behaviors correctly. Preserve caller-used aliases and method signatures.

Replace Mootensai persistence implementations with the native foundation where applicable. Preserve ordinary ArticleTag and WidgetImage persistence. Review audit/time semantics, status values, soft-delete scopes, expected lock versions and related-record atomicity according to the plan. Do not silently change business behavior to fit the new foundation.

Port existing validation, publication, tags, uploads, documents, personnel, social accounts and widget behavior. Use focused changes and existing Yii2 mechanisms. Record any application-layer adaptation for the appropriate later stage.

Do not modify database schema, dependencies, backend CRUD/search/forms, frontend or API integration. Do not activate incomplete project models in existing workflows.

## 3. Verify with the maintainer

Follow the execution policy in project.md. Inspect source and Git directly; do not delegate routine repository checks.

Prepare focused tests and concise actual PHP lint and test commands for the maintainer to execute on the disposable test database. Do not run application commands, SQL, generator commands, lint or tests yourself.

Prioritize the model behavior, native persistence, relation, stale-write, rollback, file and cache checks in the plan. Wait for reported results before marking checks passed. Correct focused failures and request only necessary reruns.

## 4. Record results and stop

Update the Stage 05 checklist, implementation findings, model responsibility inventory, actual verification results and pending checks. Audit remaining Mootensai references without removing packages. Record the Stage 06–08 handover, update the master status and document actual project behavior or overrides only where needed.

Report changed files, preserved behavior, compatibility decisions, verification evidence and unresolved risks. Distinguish domain implementation from end-to-end integration.

Do not commit or push. Do not modify main. Stop after Stage 05; do not execute Stage 06.
