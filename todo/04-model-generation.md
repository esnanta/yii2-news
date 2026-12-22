# Model Generation

**Role: WHAT TO IMPLEMENT.** Status: proposed / pending.

Master plan: [Starter Kit Migration](starter-kit-migration.md). Dependencies: 02, 03.

## Requirements and scope

Inspect generator config and persistence foundation in current dev. Select namespace only after evaluating collisions, frontend impact and cross-namespace relations; record decision. Keep unaffected starter models excluded; explicitly include altered article, article_category, article_attachment and relevant news tables. Prefer external project config; only add generic generator changes when required and approved. If using separate namespace, verify relation resolution, FK checks, validators, PHPDoc and CRUD use canonical model mappings (including User). Audit old generated base classes for custom rules, relations and behavior; migrate custom logic to application-owned files before replacing them. Generate fresh base models using reviewed interactive commands and dry-run; do not use --force on application-owned files. Verify generated markers, query inheritance, table prefixes, composite pivot and all expected relations. Commit generated base models only when explicitly authorized.

## Implementation checklist

- [ ] Inspect current dev and relevant main/upstream source; record findings and exact refs.
- [ ] Confirm prerequisites and obtain approval for this stage and any necessary scope changes.
- [ ] Implement only the approved scope on dev.
- [ ] Update relevant concise project documentation and override records where applicable.
- [ ] Perform verification and record evidence; update master status.

## Acceptance criteria

Every selected table is eligible and has reviewed generated base model; existing application-owned logic is preserved; no manual edits to generated schema code; repeat dry-run is stable; starter foundation retained.

## Verification plan

Run generator/base, model-list, model-all or groups with --dry-run --show-code; run generation on disposable DB and inspect diff, syntax and relation tests; verify a second dry-run.

## Progress and verification results

- Completed implementation: none.
- Actual verification: not run.
- Pending: all checklist items and verification above.
- Blockers: not assessed at implementation time.
