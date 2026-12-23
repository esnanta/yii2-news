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
- Preserve unrelated working-tree changes.
- Do not commit or push changes.
- Do not modify `main`.

Verify the working branch when necessary. Avoid repetitive or unnecessary Git verification procedures.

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

Implement changes incrementally.

Keep execution prompts concise and focused on the corresponding implementation plan. Do not repeat general project instructions in every prompt.

Avoid unnecessary verification steps, redundant approval requests, and repetitive reports.

Do not expand the approved implementation scope without maintainer approval.

## 10. Execution and Verification Policy

### Agent-Executed Operations

The agent may use terminal commands and development tools for ordinary source-code development, including:

- Reading and searching repository files.
- Inspecting Git history and comparing branches.
- Reviewing source-code differences.
- Creating and editing implementation files.
- Performing necessary read-only repository checks.

Perform these operations directly when needed.

Do not delegate routine source-code inspection or Git verification to the maintainer.

Keep repository checks proportional to the task. Avoid redundant branch checks, excessive diff commands, and unnecessary verification scripts.

### Maintainer-Executed Operations

The maintainer is responsible for executing application commands and tests.

The agent must not execute:

- Yii console commands.
- Database migrations and SQL operations.
- Model and CRUD generator commands.
- Application setup and maintenance commands.
- PHP lint and testing commands.
- Codeception and other automated tests.
- Composer or npm installation and build commands.
- Docker, Make, or taskctl commands that execute application operations.
- Application servers, runtime services, or deployment commands.

Instead, provide the exact commands or scripts required for the maintainer to execute manually.

Use the actual commands available in the current implementation.

Keep commands concise and relevant to the current task.

Explain prerequisites, expected results, and important safety considerations only when necessary.

For database operations, identify the intended database target and ensure that destructive operations are not included in routine verification.

### Verification Results

When manual verification is required:

1. Complete the approved source-code implementation.
2. Provide the relevant commands or scripts to the maintainer.
3. Wait for the maintainer to report the execution results.
4. Analyze the reported results and correct implementation issues where necessary.
5. Update the implementation plan based on actual verification evidence.

Do not repeatedly request unrelated checks.

Do not mark unexecuted, pending, or blocked tests as successful.

Distinguish implementation completion from runtime verification completion.

## Core Rule

Upstream-first, schema-driven generation, native Yii2 implementation, minimal overrides, and documented customization.
