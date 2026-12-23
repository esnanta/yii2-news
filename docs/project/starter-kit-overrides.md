# Starter-kit generator overrides

- `console/config/console.php` maps the `generator` route to the existing generator controller so commands use the short `generator/<action>` route.
- `console/modules/generator/config/generator.php` selects the News model namespace, defines the `master` and `transaction` groups for the 16 project tables, and maps cross-namespace user relations to the starter-kit User model.
- `console/modules/generator/_gii/model/Generator.php` and its base model template support an optional table inclusion list and a configurable target class for relation methods, PHPDoc, native foreign-key validators, and dependency checks.
- `common/base/` and `common/behaviors/` install the five shared foundation classes directly from the generator's upstream templates. The existing persistence contract still defines where and when those classes apply.

When updating the starter kit, check whether the upstream generator provides equivalent table selection and relation mapping before carrying these changes forward.
