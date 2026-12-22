# Starter-kit baseline and overrides

| Reference | Commit |
| --- | --- |
| News local `dev` and fetched `origin/dev` | `062c0ea0f58b5bb2b53bafa0d11736d4be87fb59` |
| News local `main` and fetched `origin/main` | `a9991eeda3293b55581df55dffc6d3af2a22d127` |
| News initial replacement snapshot | `683a1c9b21f5b5b098ff97132abf73e4b5dd5ddf` |
| News completed import snapshot | `f9ce1f658adef56339bc73f9b2e364212f0b8679` |
| Imported starter-kit baseline by contents and fetched upstream `main` | `51008f1cd926b17740f36a46744fab06bbc50a58` |

## Import evidence

News `main` is the merge base of News `main` and `dev`. The starter-kit history has no common ancestor with News `dev`. The import attribution uses direct Git tree comparisons. The first News replacement snapshot closely resembles starter-kit `9ad8d088c990a797766efcc8f770f4d39a3c5c66`, with tooling, documentation, safeguards, and tests missing from that snapshot. The next News commit adds those files alongside the generator and hosting scripts. Its generator tree matches upstream `51008f1c`. It also has the same `todo/README.md` blob as `51008f1c`, the file that distinguishes that upstream commit from its parent `1c9ae4c7`. Its remaining 22 path differences are listed below. The exact upstream checkout used for the first replacement snapshot is unproven.

The completed baseline and current upstream are the same commit. Comparing that baseline directly with pinned `dev` shows 46 changed paths, including later News instructions and plans. Git verified identical content and modes for `AGENTS.md`, the two principles files, the full migration and generator trees, application code under `api/`, `backend/` (apart from one mode change below), and `frontend/`, plus tests, hosting scripts, Makefile, and dependency manifests.

## Existing differences

| Paths | Observed difference and impact |
| --- | --- |
| `.github/workflows/main.yml` | Same blob as News `main`. The workflow uses PHP 8.0 despite the PHP 8.4 Composer requirement and omits the upstream Composer validation, audit and asset jobs. |
| `.github/workflows/{commits,release}.yml`, `.github/{PULL_REQUEST_TEMPLATE,SUPPORT}.md`, `.github/dependabot.yml` | Upstream workflows and repository metadata are absent from the import. |
| `.gitignore` | News ignore patterns replace upstream generated actor, hook and local tooling exclusions. Root `AGENTS.md` is tracked despite the ignore rule. |
| `.ai/mcp/mcp.json`, `.idea/` | The import includes a local tool config and eleven IDE files. Four IDE config files differ from News `main`. The other paths in the import delta match News `main`. |
| `backend/runtime/.gitignore` | Matches the News `main` mode of 100644. The blob matches upstream. |
| `storage/web/source/.gitignore`, `storage/web/source/.htaccess` | News keeps the upload directory ignored except for `.gitignore`. The upstream Apache uploaded-file execution guard is absent from the tracked directory. Verify the guard in the deployed storage directory during hosting verification. |
| `.agents/project.md`, `todo/` | News instructions and stage plans were added after the import. News also extended upstream's `todo/README.md`. |

This comparison establishes where the differences entered the tree. The commit messages do not record the rationale for the CI, ignore, IDE or storage differences.
