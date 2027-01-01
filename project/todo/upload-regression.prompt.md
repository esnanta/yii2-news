# Upload Regression — Execution Prompt

Work on branch `dev` only. Use `main` as the read-only reference for existing business behavior.

Read and follow [upload-regression.md](upload-regression.md), its required references, and applicable repository instructions. The plan is authoritative for scope, priorities, acceptance criteria and progress.

Continue from the first incomplete task relevant to the reported failure. Inspect existing implementations, configuration, dependencies, tests and fixtures. Establish the cause using available evidence; distinguish upload, persistence, filesystem, HTTP delivery and environment failures.

Prefer supported configuration and existing framework extension points. Verify their contracts against the current checkout, extend existing regression tests, and apply the smallest justified fix. Preserve Starter Kit files, database schema, business rules, security controls and generated-model boundaries. Do not introduce unnecessary abstractions or dependencies. Obtain approval for changes outside the approved scope.

Follow the project execution policy. Provide relevant commands for maintainer execution, record actual results and blockers, and leave unexecuted verification pending.

Update the plan checklist and evidence as work progresses. Report findings, changed files and remaining verification. Do not commit or push changes.
