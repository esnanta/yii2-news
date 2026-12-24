# Project Dummy Data

**Role: WHAT TO IMPLEMENT.** Status: approved / implementation pending.

Follow [planning rules](README.md) and [project instructions](../.agents/project.md). This is an independent optional development task; it does not gate installation, deployment or release. Dependencies: project console, domain models and frontend integration (Stages 03, 05 and 07).

## 1. Requirements and scope

Provide realistic, deterministic Indonesian sample content for a prepared News development database. Use PHP 8.4, native Yii2 console and ActiveRecord, existing model validation, relations and persistence behaviors. Keep starter-kit code, schema, migration history and existing records unchanged. Do not add dependencies, Taskctl tasks, Bash scripts, API changes or deployment steps.

### 1.1. File placement

```text
console/controllers/ProjectDummyController.php
common/migrations/project/dummy/
    author.php
    author_social_account.php
    staff.php
    staff_social_account.php
    office_social_account.php
    article.php
    document.php
    about.php
```

Keep data definitions in simple PHP arrays and orchestration in the console controller. Use canonical `common/models/project` models for News content and `common/models/Page` for About. Do not create a new About model or migration class. Keep dummy data outside `project/setup`, `project/migrate` and normal migration discovery.

### 1.2. Console commands

Run from the repository root. Run the first command for all data **or** an individual command for a subset.

| Command | Purpose |
| --- | --- |
| `php console/yii project-dummy` | Seed all dummy data. |
| `php console/yii project-dummy/author` | Seed authors and their social accounts. |
| `php console/yii project-dummy/staff` | Seed staff and their social accounts. |
| `php console/yii project-dummy/office-social-account` | Seed institutional social accounts. |
| `php console/yii project-dummy/article` | Seed articles. |
| `php console/yii project-dummy/document` | Seed documents and usable files. |
| `php console/yii project-dummy/about` | Seed one About page. |

The default action runs dependencies in order, with one target confirmation. Individual actions resolve their prerequisites without silently seeding unrelated datasets; report missing prerequisites and the command needed. Follow existing `ProjectController` target confirmation and exit-code conventions. Dummy data is for a disposable development/test database, not production.

## 2. Data requirements

Target counts on a prepared database without conflicting records:

| Dataset | Count | Requirements |
| --- | ---: | --- |
| Author | 8 | Fictional names, descriptions, profile photos and office relations. |
| Author Social Account | 16 | Two accounts per dummy author. |
| Staff | 12 | Fictional names, initials, gender, job titles, descriptions, photos and active status. |
| Staff Social Account | 24 | Two accounts per dummy staff member. |
| Office Social Account | 5 | Institutional accounts for the existing target office. |
| Article | 40 | Indonesian titles and bodies, author/category relations, tags, thumbnails, varied publication dates and some pinned articles. |
| Document | 15 | Indonesian reports, announcements, guidelines, schedules and publications; valid files and metadata. |
| Page (About) | 1 | Published institutional profile with slug `about`. |
| **Total** | **121** | Excludes existing master data, tag/pivot records and files. |

Reuse existing Office, JobTitle, ArticleCategory, DocumentCategory and SocialPlatform records; resolve by stable keys or deterministic selection, never hardcode database IDs. Use existing categories across articles and documents. Inspect required seed data, actual model rules, audit behavior and query scopes before implementation. Report missing prerequisites rather than changing master data or schema without approval. Link articles to dummy authors; ensure article dates use the canonical datetime format and publication boundaries. Use fictional personal information and reserved example-domain URLs; do not link to real people's social accounts.

### 2.1. Social accounts

Use the existing platform codes (e.g. Facebook, Instagram, YouTube, LinkedIn and X where available). Set title, profile URL, primary/visible flags and sequence according to actual model constants and validation. Include visible and hidden examples where useful, with at most one primary account per owner. Respect unique owner/platform pairs, including soft-deleted records. Do not attach dummy personal accounts to existing real authors or staff. Do not overwrite existing office accounts; report skipped conflicts and any shortfall in target counts.

### 2.2. Images and documents

Use existing images from `frontend/web/themes/bootstrap4news/assets/img/`. Inspect actual files and choose suitable profile and news images. Build frontend URLs from `@frontendUrl`; use existing aliases for filesystem paths and storage URLs. Do not hardcode a host or assume installation at the domain root. Verify image existence and compatibility with current rendering/Glide behavior. Reuse theme images directly where supported; do not duplicate About images into storage. For model fields that require storage-backed files, follow the existing storage contract and copy only the required sample files into a dedicated dummy directory if necessary.

Documents must have real readable files, not fictitious paths. Include simple valid PDF samples and image documents, using existing assets or installed capabilities without adding dependencies. Set document type, MIME, filename, size, issue date, category, visibility and counters consistently. Include public and private examples for authorization checks. Store files under a dedicated dummy path compatible with `Document::getStorageFilePath()` and existing preview/download actions. Never overwrite unrelated files. Track newly created files and clean them up if the corresponding transaction fails; preserve pre-existing files.

### 2.3. Page About

Insert exactly one sample record into `page` via `common/models/Page`: slug `about`, title `Tentang Kami`, status `Page::STATUS_PUBLISHED`, default view, timestamps from model behavior. Skip an existing `about` slug regardless of status; never replace its content.

Use one HTML body with the following Indonesian content:

- Profil Institusi: an illustrative institutional profile and one main image.
- Sejarah Singkat: a fictional institutional history without claims about a real institution.
- Visi dan Misi: professional, transparent, innovative public service and a mission list.
- Tugas dan Fungsi: planning, coordination, service, information management and evaluation.
- Kegiatan Institusi: two illustrative images and descriptions of sample activities.
- Komitmen Pelayanan: integrity, professionalism and accountability.

Use 2–3 existing theme images in total, with meaningful alt text and Bootstrap 4 classes (`img-fluid`, `mb-3`, `row`, `col-md-6`) where supported by the existing Page rendering/sanitization contract. Resolve image URLs when seeding using `@frontendUrl`; do not embed PHP in stored HTML. Verify the images and responsive layout without changing theme, CSS, Page model, frontend controller or sanitization rules. If existing rendering strips required markup, report the limitation rather than weakening security.

## 3. Execution and safety

- Confirm the selected database before writes; use existing console conventions and restrict intended use to development/test databases. Do not run against production.
- Use deterministic dummy identifiers and check existing records, including soft-deleted records where relevant. Repeated runs must not duplicate, restore, update or delete existing records. Do not mistake unrelated records for dummy owners.
- Use validated ActiveRecord saves and existing audit, UUID, version and soft-delete behavior. Do not detach behaviors or bypass validation to force insertion.
- Use a database transaction for the selected action (all datasets for the default action); roll back on failure. Account for filesystem writes separately as described above.
- Report inserted/skipped counts by dataset, missing prerequisites and actionable errors. Return a nonzero exit code on failure or canceled confirmation.
- Keep implementation simple; no generic seeding framework, extra services or unrelated refactoring.

## 4. Implementation checklist

- [ ] Inspect current dev, project instructions, console configuration, seed/master data, model rules, aliases, theme images, storage and Page rendering.
- [ ] Add `ProjectDummyController` and eight data files; implement default and individual routes.
- [ ] Implement deterministic relation resolution, validation, confirmation, transaction handling, idempotency and summaries.
- [ ] Seed authors, staff, social accounts, articles, documents and the single illustrated About page.
- [ ] Verify real document files, storage compatibility and cleanup on failure.
- [ ] Add focused tests for persistence, repeated execution, existing-record preservation, dependency failures and rollback.
- [ ] Update `docs/project/console.md` and correct relevant dummy-data notes in `docs/project/migrations.md` after implementation; keep usage instructions concise.
- [ ] Provide maintainer verification commands and record actual results and pending browser checks.

## 5. Acceptance criteria and verification

All commands are discoverable through Yii console help. On a prepared disposable database, the default route creates the planned datasets subject to existing-record conflicts and available master data. Individual routes work with their documented prerequisites. Relations, flags, dates, audit values and files are valid. A second run adds no duplicates or unintended changes. Existing About content and social accounts remain untouched, including soft-deleted conflicts. A controlled failure leaves no partial database writes or newly orphaned files. Setup and migration routes do not seed dummy data.

Follow the maintainer execution policy in `/.agents/project.md` and test instructions. Inspect the actual test configuration, implement focused coverage and provide commands for the maintainer to run PHP lint, console help, seed/rerun and tests against a disposable database. Do not run against a shared or production database. Verify actual counts and relations rather than relying only on exit codes. Browser checks cover homepage and pinned news, article/author/staff detail, social links and visibility, Document GridView and preview/download, and `page/about` with responsive images. Do not mark checks passed without evidence.

## 6. Progress and verification

- Planning: approved by maintainer. Implementation not started.
- Source review: dev project console, canonical Author, Staff, Article, Document and social-account models, and starter-kit Page inspected during planning.
- Pending: exact asset inventory, master data and storage compatibility, implementation, lint, runtime tests and browser verification.
- No changes to Stage 06/07 verification status, API, deployment or release plans. Do not commit or push.
