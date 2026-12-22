# Database Migration

**Role: WHAT TO IMPLEMENT.** Status: proposed / pending.

Master plan: [Starter Kit Migration](starter-kit-migration.md). Dependencies: 01.

## Requirements and scope

Audit historical migrations and actual schema/history, including migration dependencies, foreign keys, indexes and seeds. Keep original starter migrations byte-identical; move project migrations to project/db, seed, rbac and dummy by responsibility without renaming applied classes. Preserve historical execution ordering (including seed dependencies) and reconcile existing history with any project history tables already supported by dev. Add forward migrations to normalize applicable tables to generator contract: non-null created_at, UUID length 36 non-null, verlock and is_deleted non-null default 0, nullable remaining audit columns. Backfill deterministically using historical evidence; check timezone, status semantics, deleted_by=0, uniqueness and orphan rows. Keep article_tag composite key and ordinary persistence when appropriate. Do not rewrite applied migration bodies or reset data. Review upstream migrations for compatibility with altered article tables.

## Implementation checklist

- [ ] Inspect current dev and relevant main/upstream source; record findings and exact refs.
- [ ] Confirm prerequisites and obtain approval for this stage and any necessary scope changes.
- [ ] Implement only the approved scope on dev.
- [ ] Update relevant concise project documentation and override records where applicable.
- [ ] Perform verification and record evidence; update master status.

## Acceptance criteria

Fresh and legacy upgrade paths preserve rows, relationships, timestamps and history; all applicable tables satisfy generator schema validation; second migration run does not repeat operations.

## Verification plan

Use disposable MySQL databases and representative sanitized legacy data; compare counts, keys, history, schema and selected values; test migration failure/recovery and report limitations of MySQL DDL rollback.

## Progress and verification results

- Completed implementation: none.
- Actual verification: not run.
- Pending: all checklist items and verification above.
- Blockers: not assessed at implementation time.
