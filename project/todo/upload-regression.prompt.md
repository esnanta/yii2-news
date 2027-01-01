# Upload Regression — Execution Prompt

Work on branch `dev` only. Use `main` as the read-only reference for existing business behavior.

Read and follow [upload-regression.md](upload-regression.md), its required references, and applicable repository instructions. The plan is authoritative for scope, priorities, acceptance criteria and progress.

Continue the approved implementation. Apply the saveConfig change described in the plan using the supported configuration contract in the current checkout. Local uploads already work; do not require reproduction or identification of the hosting root cause before implementing.

Extend existing regression tests to verify that uploads, file storage, metadata and domain record persistence continue to work after the change. Preserve Starter Kit files, database schema, business rules and security controls. Do not introduce unnecessary abstractions or dependencies.

Follow the project execution policy: provide relevant test commands for maintainer execution. Record actual local test results and separate hosting verification from local regression verification.

Update the plan checklist and report changed files, results and remaining verification. Do not commit or push changes.
