# Starter Kit Migration

**Role: WHAT TO IMPLEMENT.** Status: proposed; planning publication authorized, implementation approval is stage-specific.

## Requirements and scope

Rebuild Yii2 News on the starter-kit baseline in dev by selectively porting functionality from main. Follow [project instructions](../.agents/project.md) and [planning rules](README.md). Keep upstream AGENTS.md unchanged. All changes stay on dev; no commit or push by default unless expressly authorized. Do not merge main wholesale, reset production data, or weaken the generator persistence contract. Preserve Bootstrap4News and public behavior; remove Mootensai persistence code. Preserve the original News README with necessary updates. Keep docs/project concise: console commands, local/hosting installation, relevant upstream overrides and essential maintenance notes.

## Stage checklist

| Stage | Plan | Depends on | Status |
| --- | --- | --- | --- |
| 01 | [Project Foundation](01-project-foundation.md) | — | Complete |
| 02 | [Database Migration](02-database-migration.md) | 01 | Complete (maintainer verification deferred) |
| 03 | [Console Integration](03-console-integration.md) | 02 | Complete (legacy verification deferred) |
| 04 | [Model Generation](04-model-generation.md) | 02, 03 | Complete |
| 05 | [Domain Integration](05-domain-integration.md) | 04 | Complete |
| 06 | [Backend Integration](06-backend-integration.md) | 05 | Focused tests passed, browser verification pending |
| 07 | [Frontend Integration](07-frontend-integration.md) | 05, 06 | Focused tests passed, browser verification pending |
| 08 | [API Integration](08-api-integration.md) | 05 | Pending |
| 09 | [Installation and Deployment](09-installation-deployment.md) | 03–08 | Pending |
| 10 | [Release Verification](10-release-verification.md) | 01–09 | Pending |

## Acceptance criteria

- Original starter-kit migrations and AGENTS.md remain unchanged; necessary upstream overrides documented.
- Fresh installation and legacy database upgrade succeed without data loss or duplicate migrations.
- Generator-compatible schema, regenerated base models, preserved application-owned logic and no obsolete Mootensai persistence dependency.
- Backend, RBAC, frontend, API and deployment verified; legacy behavior preserved unless approved otherwise.
- Record actual verification and pending checks in stage plans. No release or merge to main without maintainer approval.

## Progress and verification

- Project instructions already exist on dev (observed at 2462bc7d5d2b94e951434de0e27315f73a71126d).
- Stage 01 recorded the imported starter-kit baseline and current overrides. See the [baseline record](../docs/project/starter-kit-baseline.md) and [Stage 01 verification](01-project-foundation.md#progress-and-verification-results).
- Stage 02 implementation passed fresh, starter-kit and synthetic legacy migration checks on disposable MySQL. The maintainer approved closing Stage 02 and will run the remaining MySQL 8.4 verification on a disposable legacy copy. See [Stage 02 verification](02-database-migration.md#progress-and-verification-results).
- Stage 03 console integration is complete by maintainer direction. Console help, PHP syntax, fresh setup, and a no-op rerun passed. The maintainer will verify the legacy upgrade separately.
- Stage 04 generated models and queries for 16 project tables. The maintainer reported passing lint, five runtime checks, and unchanged repeat previews. See [Stage 04 verification and handover](04-model-generation.md#verification-results).
- Stage 05 is complete. The maintainer reported passing PHP lint, an unchanged six-file foundation dry-run, and passing results for all four `ProjectDomainTest` cases across two runs.
- Stage 06 ported the backend MVC and its five focused functional cases passed across two runs. Successful upload, download and widget writes await manual browser verification.

- Stage 07 integrated the Bootstrap4News portal, public project-model routes and the approved Document GridView and detail card. The maintainer confirmed clean targeted lint and passed 11 focused tests with 129 assertions after the initial fixes. Browser verification remains pending. See [Stage 07 verification](07-frontend-integration.md#verification-status).
