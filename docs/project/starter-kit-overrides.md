# Starter-kit generator overrides

- `console/config/console.php` maps the `generator` route to the existing generator controller so commands use the short `generator/<action>` route.
- `console/modules/generator/config/generator.php` selects the News model namespace, defines the `master` and `transaction` groups for the 16 project tables, and maps cross-namespace user relations to the starter-kit User model.
- `console/modules/generator/_gii/model/Generator.php` and its base model template support an optional table inclusion list and a configurable target class for relation methods, PHPDoc, native foreign-key validators, and dependency checks.
- `common/base/` and `common/behaviors/` install the five shared foundation classes directly from the generator's upstream templates. The existing persistence contract still defines where and when those classes apply.
- Stage 05's shared `common/behaviors/UploadBehavior.php` has a matching generator template and is included in the foundation preview. It keeps replaced files until the database transaction commits and retains files for versioned records that are soft-deleted.

When updating the starter kit, check whether the upstream generator provides equivalent table selection and relation mapping before carrying these changes forward.

## Backend routing and navigation

- `backend/config/web.php` denies direct access to `content/article` and `content/category` through the existing global access rules. News uses the top-level backend controllers. Page remains at `content/page`, and the starter-kit module sources stay in place.
- `backend/views/layouts/common.php` adds permission-aware News menu entries into the existing AdminLTE sidebar. Backend admission, RBAC administration, and the original module source remain unchanged.


## Frontend portal

- `frontend/config/web.php` applies the Bootstrap4News view theme and retains the starter-kit user module. News public controllers use project models. Page, authentication and profile continue to use the starter-kit models and workflows.
- `common/sitemap/UrlsIterator.php` uses project articles and their DATETIME modification times alongside starter-kit pages.
- The Document index uses Yii GridView with the existing search and pagination. File links resolve through the public document routes, which check visibility before serving files.

## Single-origin installation

- Backend request, identity cookie and session names are distinct from frontend to prevent collisions on a shared hostname.
