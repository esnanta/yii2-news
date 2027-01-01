# Upload Regression — Implementation Plan

**Status:** Approved for planning; implementation and runtime verification pending.
**Target branch:** `dev`. Use `main` as the read-only reference for existing business behavior.

## Objective

Restore reliable file uploads in Yii2 News and prevent recurrence through focused regression tests. Preserve existing workflows, database schema, security rules, and the Starter Kit foundation.

## Required references

- [/AGENTS.md](../../AGENTS.md)
- [Project instructions](../../.agents/project.md)
- [Software engineering principles](../../.agents/se_principle.md)
- [Testing principles](../../.agents/testing_principles.md)
- [Test instructions](../../tests/AGENTS.md)
- [Testing guide](../../tests/README.md)
- [TODO workflow](README.md)

## Scope

| Domain | Upload contract |
| --- | --- |
| WidgetImage | image |
| Article | thumbnail, attachments, Imperavi body images |
| Staff | image |
| Author | image |
| Document | documentFile |

Inspect other upload consumers discovered during the audit. Use Starter Kit user profile and file management uploads as comparison paths; change them only if evidence shows they are affected and the change is within the approved scope.

Preserve the current filekit storage, routes, business limits, access rules, persistence and frontend presentation. Do not introduce dependencies, schema changes, new test suites, universal upload controllers or unnecessary services. Obtain approval for any required scope expansion or unavoidable upstream modifications, and document the latter as required by project instructions.

## Stage 01 — Upload audit

- [ ] Inspect current branch, relevant source, existing tests, fixtures, suite configs and applicable generator ownership boundaries.
- [ ] Compare relevant upload contracts with main, including create/update/delete workflows.
- [ ] Inventory views, JS assets, routes, RBAC, CSRF, validators, session handling, storage aliases, filesystem permissions, FileStorageItem logging, metadata mapping, persistence and frontend URL construction.
- [ ] Inspect ProjectContentController, UploadBehavior, UploadRules, filekit implementation/version and UploadHelper. Verify actual filekit request/response and session contracts, rather than assuming them.
- [ ] Investigate candidate issues: CSRF token transmission, pending upload metadata and WidgetImage update verlock (confirm model inheritance and form contract). These are hypotheses, not established causes.
- [ ] Establish where the reported failure occurs (upload request, form save or image rendering); request focused maintainer evidence if needed. Separate deployment/environment failures from application and test-harness failures.
- [ ] Record affected paths, existing coverage, reproduction evidence and proposed minimal fix.

## Stage 02 — Regression testing

- [ ] Extend existing tests before adding new files; follow current naming and suite conventions. Reuse UploadHelper and existing fixtures where appropriate.
- [ ] Establish dedicated TEST_DB_* connection and test-owned isolated filesystem storage before any writes. Preserve existing identity/session configuration; clean up test-owned files and database state even on failures. Do not use application dummy data or external network.
- [ ] Add the smallest regression test that reproduces each confirmed failure. Request maintainer execution before fixing where practical; record actual baseline results.
- [ ] Use common unit suite for validation and real database-backed integration coverage; backend functional suite for multipart request, response, permissions, form submission and persisted state; frontend functional suite for application-generated image references and display behavior as applicable.
- [ ] Verify browser-dependent widget and Imperavi behavior with existing JavaScript-capable acceptance infrastructure if available; otherwise document manual browser verification. Do not add a browser dependency without approval.

## Stage 03 — Upload fix

- [ ] Apply the smallest evidence-based fix in the owning application layer. Prefer existing Starter Kit, Yii2 and filekit mechanisms.
- [ ] Preserve generated base models, existing routes, file limits, CSRF, RBAC, session ownership, audit and locking contracts.
- [ ] Ensure canonical server-side metadata is used and invalid or unauthorized requests cannot alter stored state.
- [ ] Preserve existing files and metadata on failed saves or stale updates; handle replacement and deletion according to the established lifecycle, including soft delete/restore where supported.
- [ ] Do not change tests merely to hide failures or bypass security. Document any unavoidable upstream change.

## Stage 04 — Domain verification

- [ ] WidgetImage: upload, create, update/replace, retain existing image and applicable removal behavior.
- [ ] Article: thumbnail, attachment and Imperavi upload; create/update; related-record persistence and rollback; verify image display.
- [ ] Staff and Author: upload, save, replace and retain photos.
- [ ] Document: upload, save, replace and download according to existing permissions.
- [ ] Verify comparison paths and any additional affected consumers identified in Stage 01.
- [ ] Verify actual file existence/content and canonical persisted metadata, not only HTTP success. Verify frontend references and actual HTTP image delivery through the appropriate test or manual environment.

## Stage 05 — Regression verification

- [ ] Cover relevant valid, invalid and boundary file inputs (extension, MIME, size, unsafe filenames) without duplicating existing tests.
- [ ] Cover applicable guest, unauthorized and authorized requests, methods, CSRF, forged metadata and cross-session upload attempts.
- [ ] Cover unchanged state after rejection, failed persistence/rollback and stale updates; cover shared create/update/delete/restore, audit and UUID behavior where affected and applicable. Exercise concurrency only when locking guarantees are claimed.
- [ ] Verify test isolation and cleanup, including filesystem effects outside database transactions.
- [ ] Provide focused syntax/test commands and related suite commands from actual checkout and tests/README.md for maintainer execution. Do not execute application commands, lint, migrations, tests, builds or deployment as an agent.
- [ ] Record actual results, distinguish infrastructure blockers from application failures, and update relevant documentation only if usage changes.
- [ ] Review final diff; leave unrelated files untouched. Do not commit or push implementation changes.

## Acceptance criteria

- Valid uploads and form saves succeed for affected domains; correct metadata and physical files persist and images are accessible where intended.
- Existing files survive unrelated edits and failed writes; replacement/removal follows existing business rules.
- Invalid and unauthorized uploads are rejected without unintended persistent changes.
- Regression tests reproduce confirmed bugs where practical and pass after fixes, with relevant suites verified by the maintainer.
- Browser-dependent behavior is verified or explicitly recorded as pending; no unsupported claim of successful verification.
- No unapproved schema, dependency, security, workflow or upstream changes.

## Progress and verification record

| Stage | Status | Evidence |
| --- | --- | --- |
| 01 | Pending | Initial source review found shared upload paths and candidate issues; runtime cause not confirmed. |
| 02 | Pending | Existing UploadHelper identified; coverage inventory and reproduction not yet performed. |
| 03 | Pending | No implementation changes. |
| 04 | Pending | No runtime verification. |
| 05 | Pending | No tests executed. |

Record commands, actual outcomes, blockers and remaining checks here as work proceeds. Keep implementation completion separate from verification completion.
