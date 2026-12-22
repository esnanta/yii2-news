# Backend Integration

**Role: WHAT TO IMPLEMENT.** Status: proposed / pending.

Master plan: [Starter Kit Migration](starter-kit-migration.md). Dependencies: 05.

## Requirements and scope

Restore backend/modules/content to upstream baseline; keep other starter modules unchanged wherever possible. Port Article, Category, Author, Document, Office, Staff, JobTitle, SocialPlatform and social-account/category CRUD to backend/controllers, models/search and views as needed. Evaluate Page and WidgetImage separately; do not move unchanged upstream features unnecessarily. Preserve custom editors, forms, attachments and filters; generator only fills missing scaffold. Update routes, sidebar, links, RBAC and ownership checks; prevent direct access to incompatible upstream article/category CRUD even if menu hidden. Review old permissions and migrate them without losing assignments. Audit file/system/widget/RBAC changes and retain upstream security improvements. Document only necessary overrides.

## Implementation checklist

- [ ] Inspect current dev and relevant main/upstream source; record findings and exact refs.
- [ ] Confirm prerequisites and obtain approval for this stage and any necessary scope changes.
- [ ] Implement only the approved scope on dev.
- [ ] Update relevant concise project documentation and override records where applicable.
- [ ] Perform verification and record evidence; update master status.

## Acceptance criteria

All required CRUD and navigation work; permissions enforce intended access including direct legacy routes; incompatible duplicate write paths are disabled; content module matches upstream.

## Verification plan

Functional tests for admin/manager/user/guest, old/new routes, create/edit/delete/restore, stale edit, upload, validation and menu visibility; compare module hashes.

## Progress and verification results

- Completed implementation: none.
- Actual verification: not run.
- Pending: all checklist items and verification above.
- Blockers: not assessed at implementation time.
