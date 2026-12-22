# Installation and Deployment

**Role: WHAT TO IMPLEMENT.** Status: proposed / pending.

Master plan: [Starter Kit Migration](starter-kit-migration.md). Dependencies: 03–08.

## Requirements and scope

Compare main README, hosting docs, taskctl workflows and dev Makefile/scripts/Docker stack. Keep upstream deployment tools where viable; port only necessary shared-hosting and local configuration. Review PHP/Composer/Node requirements and required extensions including intl, URL/base paths, writable storage, assets, environment secrets and production debug settings. Ask before dependency/CI/service changes as required by AGENTS.md. Remove obsolete dependencies only after source audit and approval. Preserve News README structure, screenshots, license and features with accurate commands and relative links; document actual local and hosting steps in docs/project/installation.md and necessary maintenance/upgrade notes. Do not publish default credentials as safe for production.

## Implementation checklist

- [ ] Inspect current dev and relevant main/upstream source; record findings and exact refs.
- [ ] Confirm prerequisites and obtain approval for this stage and any necessary scope changes.
- [ ] Implement only the approved scope on dev.
- [ ] Update relevant concise project documentation and override records where applicable.
- [ ] Perform verification and record evidence; update master status.

## Acceptance criteria

Supported local and hosting install/upgrade paths documented and verified where possible; dependencies resolve; assets build; root README describes implemented behavior; no secrets committed.

## Verification plan

Run composer/npm checks, build, fresh local installation, representative hosting/subpath smoke tests and config validation; report hosting checks blocked by unavailable environment.

## Progress and verification results

- Completed implementation: none.
- Actual verification: not run.
- Pending: all checklist items and verification above.
- Blockers: not assessed at implementation time.
