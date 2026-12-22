# Domain Integration

**Role: WHAT TO IMPLEMENT.** Status: proposed / pending.

Master plan: [Starter Kit Migration](starter-kit-migration.md). Dependencies: 04.

## Requirements and scope

Port extended models, custom queries, existing services and necessary helpers from main. Use native Yii2 and starter foundation; eliminate Mootensai UUIDBehavior, RelationTrait and OptimisticLockValidator. Merge parent behaviors/rules appropriately; use locking and soft-delete contracts, UTC audit semantics, correct table aliases and safe attributes. Preserve article status, author, category, tags, pinned state, upload/attachments, publication, documents, staff, office, social accounts and widget image behavior. Ensure tag/master-detail changes are atomic where needed, handle failures and avoid unexpected deletion or counter changes. Audit all remaining Mootensai references; remove dependency only after approval and verified absence of consumers. Preserve canonical domain logic shared by frontend/backend/API.

## Implementation checklist

- [ ] Inspect current dev and relevant main/upstream source; record findings and exact refs.
- [ ] Confirm prerequisites and obtain approval for this stage and any necessary scope changes.
- [ ] Implement only the approved scope on dev.
- [ ] Update relevant concise project documentation and override records where applicable.
- [ ] Perform verification and record evidence; update master status.

## Acceptance criteria

Domain behavior matches approved legacy requirements; audit, UUID, locking and soft delete work; no Mootensai persistence references; cross-model writes are consistent.

## Verification plan

Run unit and database integration tests for status, publication, relations, upload, rollback, stale edits, soft delete/restore, UUID and audit; check source/dependency references.

## Progress and verification results

- Completed implementation: none.
- Actual verification: not run.
- Pending: all checklist items and verification above.
- Blockers: not assessed at implementation time.
