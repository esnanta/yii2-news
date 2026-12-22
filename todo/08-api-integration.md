# API Integration

**Role: WHAT TO IMPLEMENT.** Status: proposed / pending.

Master plan: [Starter Kit Migration](starter-kit-migration.md). Dependencies: 05.

## Requirements and scope

Audit main API routes/resources and dev upstream API. Port only needed news-specific behavior, model references, serialization, filter and timestamp conversions. Preserve existing API response contract and public routes unless an explicit change is approved. Enforce publication, soft-delete, authentication/authorization and input restrictions. Avoid exposing internal audit/locking fields unless contract requires them; preserve upstream security improvements.

## Implementation checklist

- [ ] Inspect current dev and relevant main/upstream source; record findings and exact refs.
- [ ] Confirm prerequisites and obtain approval for this stage and any necessary scope changes.
- [ ] Implement only the approved scope on dev.
- [ ] Update relevant concise project documentation and override records where applicable.
- [ ] Perform verification and record evidence; update master status.

## Acceptance criteria

Existing supported endpoints retain expected response shape and access rules; no draft/deleted data leakage; API uses canonical models.

## Verification plan

Run API functional tests for list/detail, filters, pagination, invalid IDs, auth and visibility; compare representative legacy responses.

## Progress and verification results

- Completed implementation: none.
- Actual verification: not run.
- Pending: all checklist items and verification above.
- Blockers: not assessed at implementation time.
