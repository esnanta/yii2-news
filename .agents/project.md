# Yii2 News — Project Instructions

**Role: PROJECT-SPECIFIC DEVELOPMENT RULES.**

## 1. Required References

Before starting any project task, read and follow:

- [AGENTS.md](../AGENTS.md) — HOW TO WORK.
- [Software Engineering Principles](se_principle.md) — HOW TO DESIGN.
- [Testing Principles](testing_principles.md) — HOW TO TEST.
- [TODO README](../project/todo/README.md) — WHAT TO IMPLEMENT.

These project-specific instructions complement the upstream starter-kit instructions.

Do not duplicate or unnecessarily modify upstream instructions.

## 2. Project Foundation

Yii2 News is based on Yii2 Starter Kit.

- Upstream: https://github.com/esnanta/yii2-starter-kit
- Project: https://github.com/esnanta/yii2-news

Preserve the upstream starter kit whenever possible.

Prefer project-specific additions, native Yii2 features, and existing extension mechanisms over direct modifications to starter-kit files.

Keep `/AGENTS.md` and the upstream software engineering and testing principles unchanged.

Document unavoidable starter-kit modifications in `/docs/project/`.

## 3. Primary Objective

The primary objective is to reorganize and improve the Yii2 News source-code structure using the current Yii2 Starter Kit as its foundation.

This work is a structural refactoring, not a redesign of the application.

The existing Yii2 News implementation in `main` is the reference for:

- Database schema.
- Business rules.
- Application workflows.
- Existing features.
- Data relationships.
- User-facing behavior.
- Backend and frontend functionality.
- Public URLs and API contracts.

The implementation in `dev` must preserve functional equivalence with `main`.

Changes may include:

- File and directory organization.
- Model namespaces.
- Class inheritance.
- Generated model structure.
- Controller and view placement.
- Shared components and behaviors.
- Console command organization.
- Removal of obsolete implementation dependencies.
- Integration with existing starter-kit mechanisms.

Do not change business requirements, introduce unrelated features, or redesign existing workflows as part of structural refactoring.

Prefer the smallest changes necessary to achieve a cleaner, maintainable, and upgrade-friendly codebase.

## 4. Branch Policy

All implementation changes, including code, migrations, configuration, tests, and documentation, must be made exclusively on the `dev` branch.

- Use `main` (or `master` where applicable) as the read-only reference for existing Yii2 News functionality.
- Use `dev` as the starter-kit integration and development branch.
- Port functionality selectively from `main` to `dev`.
- Do not blindly merge or copy legacy implementations.
- Preserve unrelated working-tree changes.
- Do not modify `main`.
- Do not commit or push changes.

Verify the working branch before modifying files.

Avoid repetitive or unnecessary Git verification procedures.

Integration into `main` requires explicit maintainer approval.

## 5. Database Compatibility and Migrations

The existing Yii2 News database schema is the authoritative database structure.

The database schema used by `dev` must remain equivalent to the database schema used by the existing Yii2 News implementation in `main`.

Structural source-code refactoring must not introduce database schema differences between these branches.

Preserve:

- Existing tables and columns.
- Column names and data types.
- Column lengths and nullability.
- Default values.
- Primary keys and foreign keys.
- Indexes and constraints.
- Existing data and relationships.
- Status values and their meanings.
- Timestamp semantics.
- Migration identities and history.

Do not create, remove, rename, or alter database structures merely to simplify source-code refactoring or model generation.

Preserve the original starter-kit migrations.

Organize project-specific migration files under:

- `common/migrations/project/db/`
- `common/migrations/project/rbac/`
- `common/migrations/project/seed/`
- `common/migrations/project/dummy/`

Migration file relocation is a source-code organization change, not a database schema change.

Preserve historical migration class names, behavior, dependencies, and execution order.

Do not replay previously applied migrations.

A fresh installation must produce a database schema equivalent to the existing Yii2 News database.

An existing Yii2 News installation must remain compatible with the refactored application without requiring unnecessary database transformations.

If a database incompatibility or schema change appears necessary, report the finding and obtain explicit maintainer approval before making any change.

## 6. Models and Generator

Use the generator provided by:

`project/modules/generator/`

Use the existing Yii2 News database schema as the source of truth for model generation.

Generate schema-owned base models from the database.

Preserve application-specific validation, behaviors, relations, query scopes, constants, and business logic in application-owned models.

Use the starter-kit persistence foundation for audit, UUID, optimistic locking, and soft deletion where compatible with the existing database and application behavior.

Do not manually modify generated base models or overwrite application-owned files during routine regeneration.

Keep project-specific generator configuration separate from upstream implementation whenever practical.

Prefer existing generator capabilities before modifying its implementation.

If the existing database does not satisfy a generator requirement:

- Identify the exact incompatibility.
- Review the generator configuration and persistence implementation.
- Evaluate compatibility with the existing application behavior.
- Report the available solutions and their implications.
- Obtain maintainer approval before changing the database or persistence contract.

Do not automatically modify the database or weaken the generator persistence contract.

Model generation must support source-code restructuring without changing the existing database structure or business behavior.

## 7. Native Yii2 Implementation

Follow Yii2 MVC conventions, DRY, KISS, and YAGNI.

Do not use Mootensai persistence implementations, including:

- `mootensai\behaviors\UUIDBehavior`
- `mootensai\relation\RelationTrait`
- `mootensai\components\OptimisticLockValidator`

Replace legacy implementations with native Yii2 features and the starter-kit persistence foundation where compatible.

Preserve the observable behavior of the replaced implementations.

Review validation, relationships, audit behavior, optimistic locking, soft deletion, and related-record persistence before replacing legacy code.

Do not introduce unnecessary dependencies, architectural layers, or abstractions.

Do not rewrite working business logic merely to satisfy an architectural pattern.

## 8. MVC Structure

Preserve Yii2 MVC conventions.

The objective is to improve the organization of existing MVC files without changing application workflows or business behavior.

Keep canonical shared domain models under:

`common/models/`

Use appropriate namespaces to separate project-specific models from starter-kit models when necessary.

Place project-specific backend MVC implementations under:

- `backend/controllers/`
- `backend/models/`
- `backend/models/search/`
- `backend/views/`

Preserve the original starter-kit backend modules whenever possible, particularly:

`backend/modules/content/`

When relocating existing MVC files:

- Preserve controller actions and their behavior.
- Preserve model validation and business rules.
- Preserve search filters and sorting.
- Preserve forms and input handling.
- Preserve existing views and functionality.
- Preserve authentication and authorization requirements.
- Preserve data access and persistence behavior.
- Update namespaces, imports, routes, and references as required.

Review navigation, routing, RBAC, and direct access permissions when relocating controllers.

Prevent incompatible or duplicate write paths to the same database tables.

Do not introduce a new application workflow merely because MVC files have been relocated.

Use services or shared components only when justified by existing business responsibilities.

## 9. Frontend and API Compatibility

Preserve the Bootstrap4News frontend theme:

`frontend/web/themes/bootstrap4news/`

Maintain the existing:

- Visual presentation.
- Page layouts.
- Public functionality.
- Navigation and menus.
- Article publication behavior.
- Search and filtering behavior.
- Public URLs.
- API response contracts.

Adapt controllers, models, queries, configuration, widgets, and services only where required by the new source-code organization.

Do not redesign the frontend or change existing API behavior as part of structural refactoring.

Report unavoidable compatibility changes and obtain approval before implementation.

## 10. Starter Kit Preservation

Keep original starter-kit files and implementations as close to upstream as reasonably possible.

Prefer:

1. Existing starter-kit implementations.
2. Native Yii2 configuration and extension mechanisms.
3. Project-specific additions.
4. Minimal modifications to original starter-kit files.

Do not replace an entire starter-kit file or module when a smaller integration change is sufficient.

Preserve original starter-kit files in their original locations wherever practical.

The presence of an original starter-kit implementation does not require enabling it when its behavior is incompatible with the Yii2 News database or application workflow.

Review access paths and configuration to prevent incompatible upstream implementations from interfering with project functionality.

Document unavoidable upstream modifications under:

`docs/project/starter-kit-overrides.md`

The project must remain reasonably easy to update when a new starter-kit version becomes available.

## 11. Console Integration

Reuse existing starter-kit console commands wherever practical.

Port existing Yii2 News console functionality selectively.

Organize project migration execution according to the established migration directories, dependencies, and migration history.

Preserve existing application setup and maintenance behavior.

Do not introduce unnecessary console commands or duplicate existing functionality.

Ensure console integration does not introduce database schema differences between `main` and `dev`.

Document actual project-specific console commands under:

`docs/project/console.md`

## 12. Project Documentation

Maintain concise project-specific documentation under `/docs/project/`.

Prioritize:

- Project console commands.
- Local installation.
- Hosting installation and deployment.
- Starter-kit modifications.
- Important project-specific configuration.
- Essential maintenance and upgrade procedures.

Do not duplicate existing starter-kit documentation.

Do not create unnecessary documentation files or empty placeholders.

Preserve the original Yii2 News README and update it to reflect the current implementation.

Document implemented behavior only.

Keep implementation plans, task checklists, progress, and detailed implementation findings under `/todo/`.

## 13. Implementation Workflow

Follow `/todo/README.md`.

Prepare and approve implementation plans before non-trivial changes.

Keep task scope, checklists, acceptance criteria, and progress in `/todo/`.

Implement changes incrementally.

Use `main` as the functional reference and the existing starter kit in `dev` as the implementation foundation.

Before replacing or relocating legacy code, understand its existing responsibilities and behavior.

Keep execution prompts concise and focused on the corresponding implementation plan.

Do not repeat general project instructions in every prompt.

Avoid unnecessary verification steps, redundant approval requests, and repetitive reports.

Do not expand the approved implementation scope without maintainer approval.

Structural refactoring must not become an opportunity to introduce unrelated improvements.

## 14. Execution and Verification Policy

### Agent-Executed Operations

The agent may use terminal commands and development tools for ordinary source-code development, including:

- Reading and searching repository files.
- Inspecting Git history and comparing branches.
- Reviewing source-code differences.
- Creating and editing implementation files.
- Performing necessary read-only repository checks.

Perform these operations directly when needed.

Do not delegate routine source-code inspection or Git verification to the maintainer.

Keep repository checks proportional to the task.

Avoid redundant branch checks, excessive diff commands, and unnecessary verification scripts.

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

Use actual commands available in the current implementation.

Keep commands concise and relevant to the current task.

Explain prerequisites, expected results, and important safety considerations only when necessary.

Do not include routine Git checks in maintainer verification scripts.

Do not include destructive database operations in routine verification.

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

Verification must prioritize:

- Database schema equivalence.
- Existing business behavior.
- Application workflow compatibility.
- Model and relationship compatibility.
- MVC functionality.
- Starter-kit preservation.

## Core Rule

Preserve the database, preserve the business logic, preserve the application workflow, reorganize the source code, and minimize modifications to the upstream starter kit.

### Approved Database Compatibility Migrations

The existing Yii2 News database remains the authoritative domain schema.

Technical database adjustments required for compatibility with the starter-kit persistence foundation and generator are permitted when explicitly approved by the maintainer.

Such adjustments must:

- Be implemented through new forward migrations.
- Preserve existing tables, domain attributes, relationships, and business semantics.
- Preserve existing records and valid historical values.
- Preserve migration identities and history.
- Support both fresh installations and upgrades of existing Yii2 News databases.
- Avoid unnecessary database restructuring.

The following migration is an approved compatibility migration:

`common/migrations/project/db/m261222_120000_normalize_news_persistence.php`

Retain this migration as part of the project migration sequence.

Database schema equivalence must be evaluated after applying all approved compatibility migrations.

A fresh installation and an upgraded legacy installation must converge to an equivalent target database schema.

Do not introduce additional database changes without maintainer approval.
