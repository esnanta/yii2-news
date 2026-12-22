# Release Verification

**Role: WHAT TO IMPLEMENT.** Status: proposed / pending.

Master plan: [Starter Kit Migration](starter-kit-migration.md). Dependencies: 01–09.

## Requirements and scope

Review stage checklists, outstanding blockers and approved deviations. Compare dev against pinned upstream; confirm original migrations, AGENTS.md and principles are unchanged and every necessary override has a relevant heading in docs/project. Verify generator regeneration does not overwrite custom logic. Run applicable lint, verify and Codeception suites sequentially as they share a test DB. Validate fresh and legacy upgrade, RBAC, frontend appearance, API, deployment and absence of Mootensai persistence. Review rollback/backup instructions, security and documentation accuracy. Prepare release readiness report; do not merge, tag or release without explicit approval.

## Implementation checklist

- [ ] Inspect current dev and relevant main/upstream source; record findings and exact refs.
- [ ] Confirm prerequisites and obtain approval for this stage and any necessary scope changes.
- [ ] Implement only the approved scope on dev.
- [ ] Update relevant concise project documentation and override records where applicable.
- [ ] Perform verification and record evidence; update master status.

## Acceptance criteria

All critical acceptance criteria have evidence; failures/blockers are explicit and release-blocking issues resolved or accepted by maintainer; main remains untouched.

## Verification plan

Record exact commands, environment, results and pending checks. Compare main ref and review final diff; do not label unexecuted checks as passing.

## Progress and verification results

- Completed implementation: none.
- Actual verification: not run.
- Pending: all checklist items and verification above.
- Blockers: not assessed at implementation time.
