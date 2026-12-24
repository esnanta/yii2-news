# Yii2 News project documentation

- [Project installation](installation-project.md) covers local Apache and shared hosting configuration.

- [Starter-kit baseline and overrides](starter-kit-baseline.md) records the import evidence and existing differences from upstream.
- [Project migrations](migrations.md) records directory responsibilities, migration ordering, and upgrade precautions.
- [Project console commands](console.md) covers setup, upgrades, and migration inspection.
- [Starter-kit generator overrides](starter-kit-overrides.md) records the generator integration changes.
- [Stage 01 inventory and verification](../../todo/01-project-foundation.md) records the legacy functionality and dependencies for the remaining stages.
- [Starter-kit installation](../installation.md), [console commands](../console.md), and [hosting scripts](../../scripts/README.md) describe the tools in the current checkout.

The original Yii2 News README is available in the pinned [News main snapshot](https://github.com/esnanta/yii2-news/blob/a9991eeda3293b55581df55dffc6d3af2a22d127/README.md).

## Staff directory

`/staff/index` uses the Bootstrap4News ListView by default. To switch to the filterable GridView, set `$indexView` to `'index-gridview'` in [StaffController](../../frontend/controllers/StaffController.php). Set it to `'index-listview'` to switch back. Both modes use the same public routes, pagination and staff profile page. ListView filters by name. GridView filters by name, job title and office.

Both modes order staff by ascending job-title sequence and place staff without a job title last. Column sorting applies within jobs. ListView starts each job on a new row with a group heading.
