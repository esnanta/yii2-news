# Console Integration

**Role: WHAT TO IMPLEMENT.** Status: proposed / pending.

Master plan: [Starter Kit Migration](starter-kit-migration.md). Dependencies: 02.

## Requirements and scope

Inspect existing dev AppController, migration controller maps, project migration support and main DbController. Reuse existing commands before adding new ones. Wire schema, seed, RBAC and optional dummy migrations into local/hosting setup with correct dependency order and existing history reconciliation. Ensure fresh versus upgrade workflows do not replay seeds or load dummy data in production. Port only useful DbController actions with safe validation; review destructive operations and confirmation requirements. Document real commands, prerequisites and examples in docs/project/console.md.

## Implementation checklist

- [ ] Inspect current dev and relevant main/upstream source; record findings and exact refs.
- [ ] Confirm prerequisites and obtain approval for this stage and any necessary scope changes.
- [ ] Implement only the approved scope on dev.
- [ ] Update relevant concise project documentation and override records where applicable.
- [ ] Perform verification and record evidence; update master status.

## Acceptance criteria

Setup and upgrade invoke all necessary migrations once; dummy is explicit and development-only; existing upstream commands stay compatible; console documentation matches implementation.

## Verification plan

Run console help, fresh setup, repeated upgrade, failure propagation and relevant command tests; verify docs against actual routes.

## Progress and verification results

- Completed implementation: none.
- Actual verification: not run.
- Pending: all checklist items and verification above.
- Blockers: not assessed at implementation time.
