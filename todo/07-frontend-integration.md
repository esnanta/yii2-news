# Frontend Integration

**Role: WHAT TO IMPLEMENT.** Status: proposed / pending.

Master plan: [Starter Kit Migration](starter-kit-migration.md). Dependencies: 05, 06.

## Requirements and scope

Port Bootstrap4News theme unchanged visually, related asset bundle, controllers, searches, widgets, services and configuration from main as needed. Preserve public routes, slugs, pagination, category/tag/archive filters, author/staff/document pages, menus, footer, metadata and attachment downloads. Adapt model references and datetime handling to the new domain; verify published/deleted visibility, prevent unsafe view selection and unauthorized attachment access. Review frontend theme against baseline screenshots and retain upstream security fixes. Avoid redesign.

## Implementation checklist

- [ ] Inspect current dev and relevant main/upstream source; record findings and exact refs.
- [ ] Confirm prerequisites and obtain approval for this stage and any necessary scope changes.
- [ ] Implement only the approved scope on dev.
- [ ] Update relevant concise project documentation and override records where applicable.
- [ ] Perform verification and record evidence; update master status.

## Acceptance criteria

Public portal works with existing URLs and equivalent appearance; unpublished/deleted content and restricted files are not exposed; no broken assets or navigation.

## Verification plan

Functional and acceptance checks for home, article, archive/search, author, document, staff, page, downloads and mobile layout; compare screenshots and response codes.

## Progress and verification results

- Completed implementation: none.
- Actual verification: not run.
- Pending: all checklist items and verification above.
- Blockers: not assessed at implementation time.
