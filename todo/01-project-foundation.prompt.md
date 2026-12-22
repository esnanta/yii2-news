# Execute Stage 01 — Project Foundation

**Role: WHAT TO DO NEXT.**

Execute only Stage 01 as defined in [01-project-foundation.md](01-project-foundation.md).

The implementation plan is authoritative for requirements, scope, acceptance criteria, and progress. This prompt defines the execution procedure.

## 1. Read Required Instructions

Before making any changes, read and follow:

- `/.agents/project.md`
- `/AGENTS.md`
- `/.agents/se_principle.md`
- `/.agents/testing_principles.md`
- `/todo/README.md`
- `/todo/starter-kit-migration.md`
- `/todo/01-project-foundation.md`

Read applicable nested AGENTS.md files and contributor documentation required by the repository instructions.

The maintainer's explicit instruction to execute this stage constitutes approval of its existing scope. Obtain additional approval only when a scope change or another restricted operation is required.

## 2. Verify Repository and Branch

Run the following commands from the repository root:

```bash
git branch --show-current
git status --short
git remote -v
git rev-parse HEAD
git fetch origin main dev
git rev-parse origin/main origin/dev
```

Requirements:

- The current working branch must be `dev`.
- Use `main` as the read-only reference for existing Yii2 News functionality.
- Use `dev` as the development and integration branch.
- Preserve unrelated working-tree changes.
- Stop if existing changes overlap the intended stage outputs.
- Do not automatically switch branches, reset, stash, clean, merge, rebase, or pull.
- Do not modify the `main` branch.

If the current branch is not `dev`, report the condition and stop.

## 3. Identify the Starter Kit Baseline

Inspect the upstream repository:

https://github.com/esnanta/yii2-starter-kit

Review existing Git remotes and available upstream references.

If necessary, fetch upstream without modifying the repository's remote configuration:

```bash
git fetch --no-tags https://github.com/esnanta/yii2-starter-kit.git main
git rev-parse FETCH_HEAD
```

Identify and record:

- Current local `dev` commit SHA.
- Remote `origin/dev` commit SHA.
- Remote `origin/main` commit SHA.
- Current upstream starter-kit commit SHA.
- Actual starter-kit baseline imported into `dev`.

Inspect Git ancestry using `git merge-base`, `git log`, and relevant tree or blob comparisons.

Do not assume that the latest upstream commit is the baseline imported into `dev`.

If the repositories do not share a common Git ancestor, use direct tree comparisons and document the limitation.

If the baseline cannot be established conclusively, record the available evidence and report the unresolved condition. Do not invent commit references.

## 4. Compare Repository Contents

Use the pinned commit SHAs established in the previous step.

Perform the following comparisons:

1. Yii2 News `main` against Yii2 News `dev`.
2. Imported starter-kit baseline against Yii2 News `dev`.
3. Imported starter-kit baseline against current upstream, if they differ.

Use appropriate Git commands, including:

```bash
git diff --name-status <source-sha> <target-sha>
git diff --stat <source-sha> <target-sha>
git ls-tree -r <commit-sha>
git show <commit-sha>:<file-path>
```

Inspect targeted file differences where necessary.

Do not rely solely on filenames, file counts, or three-dot Git comparisons.

Verify file contents or blob hashes for files expected to remain unchanged.

## 5. Audit Project Components

Inspect the relevant implementation in `main`, `dev`, and upstream.

Cover at least the following areas:

| Area | Inspection scope |
| --- | --- |
| Database | `common/migrations/`, migration history, schema changes, seed data, foreign keys and indexes |
| Persistence | BaseActiveRecord, BaseQuery, BaseController, audit and UUID behaviors |
| Generator | `console/modules/generator/`, registration, configuration, exclusions and persistence contract |
| Models | `common/models/`, base models, extended models, queries and legacy dependencies |
| Business logic | Services, helpers, components and behaviors |
| Backend | Controllers, models, views, modules, custom CRUD |
| Navigation | Sidebar, menu configuration, routes and links |
| Authorization | RBAC migrations, permissions and access control |
| Widgets | Starter-kit widgets and project-specific widgets |
| Frontend | Controllers, models, configuration, assets and Bootstrap4News theme |
| API | Controllers, resources, routes and serialization |
| Console | Existing setup, migration and maintenance commands |
| Dependencies | Composer and npm dependencies, including Mootensai references |
| Installation | Makefile, taskctl
