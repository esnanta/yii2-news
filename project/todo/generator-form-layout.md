# Generator Form Layout — Implementation Plan

**Status:** Implementation complete in the working tree. Focused regression tests, PHP lint and Office previews verified. Browser and transaction CRUD checks pending.
**Target branch:** `dev`.

## Objective

Standardize generated backend Create/Update forms as vertical, single-column forms, and Advanced Search as horizontal label/input forms. Use existing database column comments as field hints. Preserve existing CRUD behavior and application-owned files.

## Required references

- [Root instructions](../../AGENTS.md)
- [Project instructions](../../.agents/project.md)
- [Software engineering principles](../../.agents/se_principle.md)
- [Testing principles](../../.agents/testing_principles.md)
- [Test instructions](../../tests/AGENTS.md)
- [Testing guide](../../tests/README.md)
- [TODO workflow](README.md)
- [Generator documentation](../modules/generator/README.md)

## Scope and approved design

| Component | Standard |
| --- | --- |
| Create/Update | Vertical; one field per row, label above input, hint below input |
| Advanced Search | Horizontal; label on left, input on right; stack on small screens |
| Date range | From and To on the same desktop row with accessible individual labels; stack on small screens |
| Hints | Explicit resource configuration, then database column comment, otherwise no hint |
| Layout framework | Native Yii2 Bootstrap 4 ActiveForm and existing Bootstrap classes |
| Existing CRUD files | Preserve by default; no bulk regeneration |

Use `backend/views/article/_form.php` as the visual reference. Keep the card body, error summary, field widgets, validation, and card footer. Avoid new dependencies, custom layout engines, schema changes, changes to business rules, and unrelated styling. Do not modify Yii2 Eduenrol in this task.

## Stage 01 — Source audit and baseline

- [x] Inspect the current `dev` checkout, existing generator tests, suite configuration, backend styles/assets, and all consumers of `crudFormClass` / `crud-form`.
- [x] Inspect `_gii/crud/Generator.php`, `_gii/crud/templates/views/_form.php`, `_search.php`, `components/ReferenceCrudGenerator.php`, and `config/generator.php`.
- [x] Confirm the actual source of any multi-column Create/Update layout. The reviewed form template already emits fields sequentially; the reviewed search template uses `col-12 col-md-6 col-xl-4`.
- [x] Confirm the supported ActiveForm variants and existing Bootstrap 4 dependency. Layout selection must not depend on optimistic locking; preserve support for ordinary CRUD and persistence-contract CRUD. If a non-Bootstrap target is supported, retain its compatibility without adding dependencies.
- [x] Inspect representative column comments and document which are suitable for display. Do not alter the database schema or expose sensitive/internal metadata.
- [ ] Establish the focused regression baseline with the maintainer before changing code where practical.

## Stage 02 — Vertical Create/Update forms

- [x] Use native vertical ActiveForm layout for the Bootstrap 4 backend; keep each visible field in one row, with label, input, hint and validation feedback in their conventional positions.
- [x] Remove or adjust only the confirmed source of conflicting multi-column styling. Preserve `crud-form` hooks if used for unrelated purposes.
- [x] Preserve field order, types, Select2/date widgets, validation, error summary, hidden fields, optimistic locking, primary-key immutability, buttons and RBAC checks.
- [ ] Verify Create and Update for ordinary, master and transaction CRUD generation paths. Preserve existing application-owned Article form.

## Stage 03 — Field hints from schema comments

- [x] Reuse `Generator::$fieldHints` and the existing `generateActiveField()` hint mechanism. Pass resource overrides from `ReferenceCrudGenerator` using `crudResources[table]['fieldHints']`.
- [x] Resolve hints in this order: explicit resource override; non-empty `ColumnSchema::$comment`; no hint. An explicit empty string or null suppresses the schema comment. Distinguish absent keys from explicit null.
- [x] Trim whitespace and omit empty hints. Treat comments as plain text, not HTML or executable PHP. Ensure safe generated PHP literals and HTML-encoded runtime output, including quotes, markup and translated text.
- [x] Use the existing generator I18N mechanism (`backend` message category). Do not generate generic filler hints or infer business rules from attribute names.
- [x] Apply hints only to visible Create/Update fields. Preserve field widgets, validation and technical exclusions. Keep search hints outside this task unless needed for accessible date-range labeling.
- [x] Review representative output; use explicit suppression for unsuitable existing comments rather than changing migrations.

## Stage 04 — Horizontal Advanced Search

- [x] Replace the existing multi-column grid of independent fields with horizontal label/input rows using native Bootstrap 4 ActiveForm (`layout: horizontal`) and responsive Bootstrap classes.
- [x] Use a consistent desktop label/input alignment (initial reference: `col-sm-3` / `col-sm-9`); stack labels and controls on narrow screens.
- [x] Group each date range in one row: a common attribute label and separate accessible From/To labels and inputs. Keep the existing attribute names and bound semantics.
- [x] Align Search with the input area; retain the existing Advanced Search disclosure, GET submission, active-filter opening behavior, hidden GridView filters and Reset behavior.
- [x] Preserve search model contracts, filter selection, values including zero, sorting, relation options, AJAX/Select2 permissions, and date/time-zone behavior. Do not change filtering logic merely to improve presentation.
- [ ] Verify forms with no advanced fields, ordinary fields, and mixed date ranges and relation widgets; avoid horizontal overflow on mobile.

## Stage 05 — Regression tests and documentation

- [x] Extend existing generator coverage in the appropriate enabled Codeception suite; add focused tests only where necessary. Test project-owned output contracts rather than framework internals.
- [x] Cover vertical form layout, horizontal search layout, grouped date ranges, responsive markup and accessible label associations. Verify generated views render in representative backend requests where practical.
- [x] Cover comment fallback, explicit override, explicit suppression, absent/blank comments, special characters, HTML safety and I18N. Use synthetic schema metadata or isolated test-owned fixtures; no production data or schema changes.
- [x] Verify existing field widgets, hidden version inputs, primary-key handling, search values/filter preservation and generator ownership safeguards remain unchanged. Include ordinary and persistence-contract cases.
- [ ] Verify default generation preserves application-owned files byte for byte; dry-run writes no files. Do not use broad `--force` regeneration.
- [x] Use existing test infrastructure. Confirm dedicated `TEST_DB_*` isolation before any database writes; restore test-owned state and files.
- [x] Update `project/modules/generator/README.md` to document implemented layout and hint conventions, precedence and suppression, with concise examples.
- [x] Provide actual focused test and syntax-check commands for maintainer execution, following repository execution policy. Record actual outcomes and blockers separately; do not claim runtime success without evidence.
- [x] Review final diff; leave unrelated files untouched. Do not commit or push implementation changes.

## Acceptance criteria

- Generated Create/Update forms use a single vertical column, matching the Article reference, with conventional hint and error placement.
- Generated Advanced Search uses horizontal label/input alignment on desktop, stacks on narrow screens, and keeps related date bounds together without changing filter semantics.
- Non-empty schema comments appear as safe, translatable hints unless explicitly overridden or suppressed. Fields without useful hints remain uncluttered.
- Existing CRUD behavior, permissions, widget selection, optimistic locking, validation, persistence and ownership protections remain intact.
- Focused regression tests and PHP syntax checks pass when executed by the maintainer; responsive visual verification is recorded or explicitly pending.
- No new dependencies, unapproved schema changes, unrelated application modifications or bulk regeneration.

## Progress and verification record

| Stage | Status | Evidence |
| --- | --- | --- |
| 01 | Source audit complete | The form template already emitted a single sequence of fields. No backend CSS consumer of `crud-form` was found. Both templates selected ActiveForm via the version field. Bootstrap 4 and core ActiveForm are available. The News migrations for office, document and article contain no displayable column comments. The key storage seed's `comment` values are record data. No live comment metadata or pre-change runtime baseline was checked. The enabled backend unit suite has no existing generator tests. |
| 02 | Implemented | Bootstrap 4 uses its default vertical layout for all three CRUD modes. The optional core ActiveForm path, CSS class, and application-owned Article form are preserved. |
| 03 | Regression verified | Resource overrides use the existing hint chain. The rendered synthetic form verified comment fallback, explicit overrides and suppression, blank and absent metadata, and HTML encoding of translated hints. |
| 04 | Implemented | Native horizontal fields, accessible date groups, and an aligned submit button. GET, disclosure state, GridView filters and the index Reset link retain their existing paths. Browser verification is pending. |
| 05 | Focused regression passed | Maintainer lint passed on the four generator PHP files and on the final test file. The first Codeception run reported 4 tests, 6 assertions and 3 errors from the backend unit app's unconfigured user component. After the harness fix, Codeception 5.3.7 reported `OK (4 tests, 47 assertions)`. |

The maintainer's standard and master CRUD dry-runs for `office` each reported eight `SKIP` entries for existing application-owned targets. Both previews showed the vertical form and horizontal search configuration. The Office schema used in the previews did not exercise date ranges or hints. The dry-run transcript records the plan decisions. Byte preservation during default writing is covered by the passing temporary-file test.

Maintainer rerun after the harness fix passed both commands:

```bash
php -l tests/backend/unit/GeneratorFormLayoutTest.php &&
vendor/bin/codecept run -c tests/backend unit GeneratorFormLayoutTest.php
```

### Maintainer verification

Run from the repository root. Verify `TEST_DB_*` targets a dedicated database before enabling the test harness. See the [testing guide](../../tests/README.md) for prerequisites.

```bash
php -l project/modules/generator/_gii/crud/Generator.php &&
php -l project/modules/generator/_gii/crud/templates/views/_form.php &&
php -l project/modules/generator/_gii/crud/templates/views/_search.php &&
php -l project/modules/generator/components/ReferenceCrudGenerator.php &&
php -l tests/backend/unit/GeneratorFormLayoutTest.php
vendor/bin/codecept run -c tests/backend unit GeneratorFormLayoutTest.php
```

Preview only one eligible resource per command. `office` exercises the standard CRUD command and the master group using the same persistence-backed resource.

```bash
php console/yii generator/crud office --dry-run --show-code
php console/yii generator/crud-master --tables=office --dry-run --show-code
```

Review the generated Create/Update and search PHP, the `SKIP` report for existing custom files, and the unchanged target files. For transaction CRUD, run `php console/yii generator/crud-transaction --tables=TABLE --dry-run --show-code` with an eligible table and reviewed model in the target project. The configured transaction group has no corresponding reviewed model in this checkout. The synthetic tests cover the unversioned template and persistence-related output independently of those previews.

Use a disposable test project or test-owned view to check desktop and narrow widths, date-label focus, relation controls, search with a zero filter, and Reset. Record actual command results and visual checks here after execution.
