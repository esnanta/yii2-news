# Execute Project Dummy Data

Read [project instructions](../.agents/project.md) and required references, [planning rules](README.md), and the approved [Project Dummy Data plan](project-dummy-data.md).

1. Inspect current dev, working tree, console conventions, canonical models, existing seed/master data, theme assets, storage and Page rendering. Present any necessary scope exceptions for approval before implementation.
2. Implement the approved plan using `ProjectDummyController` and the data files under `common/migrations/project/dummy/`. Preserve existing records, validation and persistence behaviors; keep dummy data optional and separate from setup and migrations. Use native Yii2 and PHP 8.4 without new dependencies or unrelated changes.
3. Follow the maintainer execution policy. Implement focused tests, provide relevant lint, console and test commands for a disposable database, and record actual results only after evidence is available. Record pending browser checks separately.
4. Update the plan checklist, verification record and relevant console/migration documentation. Do not change other stage statuses, start API or deployment work, commit or push.
