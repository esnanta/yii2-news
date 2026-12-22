# Yii2 News — Project Instructions

**Role: PROJECT-SPECIFIC DEVELOPMENT RULES.**

## 1. Required References

Before starting any project task, read and follow:

- [AGENTS.md](../AGENTS.md) — HOW TO WORK.
- [Software Engineering Principles](se_principle.md) — HOW TO DESIGN.
- [Testing Principles](testing_principles.md) — HOW TO TEST.
- [TODO README](../todo/README.md) — WHAT TO IMPLEMENT.

These project-specific instructions complement the upstream starter-kit instructions. Do not duplicate or unnecessarily modify upstream instructions.

## 2. Project Foundation

Yii2 News is based on Yii2 Starter Kit.

- Upstream: https://github.com/esnanta/yii2-starter-kit
- Project: https://github.com/esnanta/yii2-news

Preserve the upstream starter kit whenever possible.

Prefer project-specific additions, native Yii2 features, and existing extension mechanisms over direct modifications to starter-kit files.

Keep `/AGENTS.md` and the upstream software engineering and testing principles unchanged.

Document unavoidable starter-kit modifications in `/docs/project/`.

## 3. Branch Policy

All implementation changes, including code, migrations, configuration, tests, and documentation, must be made exclusively on the `dev` branch.

During the migration:

- Use `main` as the reference for existing Yii2 News functionality.
- Use `dev` as the starter-kit integration and development branch.
- Port functionality selectively from `main` to `dev`.
- Do not blindly merge or copy legacy implementations.
- Do not commit or push changes to `main`.
- Verify the current branch before modifying files.

Integration into `main` requires explicit maintainer approval.

## 4. Database and Migrations

Preserve the original starter-kit migrations.

Place project-specific migrations under:

- `common/migrations/project/db/`
- `common/migrations/project/rbac/`
- `common/migrations/project/seed/`
- `common/migrations/project/dummy/`

Follow the persistence contract defined by the starter-kit generator where applicable.

Adapt the project database to the generator contract. Do not weaken the contract to accommodate legacy schemas.

Preserve existing data and migration history.

Verify fresh installations and existing database upgrades.

## 5. Models and Generator

Use the generator provided by:

`console/modules/generator/`

Generate schema-owned base models from the database.

Keep custom validation, behaviors, relations, query scopes, and business logic in application-owned models.

Use the starter-kit persistence foundation for audit, UUID, optimistic locking, and soft deletion.

Do not manually modify generated base models or overwrite application-owned files during routine regeneration.

Keep project-specific generator configuration separate from upstream implementation whenever practical.

## 6. Native Yii2 Implementation

Follow Yii2 MVC conventions, DRY, KISS, and YAGNI.

Do not use Mootensai persistence implementations, including:

- `mootensai\behaviors\UUIDBehavior`
- `mootensai\relation\RelationTrait`
- `mootensai\components\OptimisticLockValidator`

Replace legacy implementations with native Yii2 features and the starter-kit persistence foundation.

Avoid unnecessary dependencies and architectural abstractions.

## 7. Backend and Frontend

Preserve the original starter-kit backend modules whenever possible.

Place project-specific backend MVC implementations under:

- `backend/controllers/`
- `backend/models/`
- `backend/views/`

Keep shared domain models under `common/models/`.

Review navigation, routing, RBAC, and direct access permissions when relocating controllers.

Preserve the Bootstrap4News frontend theme:

`frontend/web/themes/bootstrap4news/`

Maintain existing frontend functionality, visual presentation, and public URLs whenever practical.

## 8. Project Documentation

Maintain concise project-specific documentation under `/docs/project/`.

Prioritize:

- Project console commands.
- Local installation.
- Hosting installation and deployment.
- Starter-kit modifications.
- Important project-specific configuration and maintenance procedures.

Do not duplicate existing starter-kit documentation.

Preserve the original Yii2 News README and update it to reflect the current implementation.

Document implemented behavior only.

## 9. Implementation Workflow

Follow `/todo/README.md`.

Prepare and approve implementation plans before non-trivial changes.

Keep task scope, checklists, acceptance criteria, and progress in `/todo/`.

Implement changes incrementally and record actual verification results.

Do not report pending, blocked, or unexecuted tests as successful.

## Core Rule

Upstream-first, schema-driven generation, native Yii2 implementation, minimal overrides, and documented customization.
