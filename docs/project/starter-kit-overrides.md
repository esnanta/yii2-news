# Starter Kit overrides

| File | Integration |
| --- | --- |
| [console/config/bootstrap.php](../../console/config/bootstrap.php) | Requires the project bootstrap, which defines the Yii `@project` alias. |
| [console/config/console.php](../../console/config/console.php) | Includes the explicit project controller map alongside the Starter Kit routes. |
| [common/config/base.php](../../common/config/base.php) | Registers the development Gii module only when its class is available, including when the console runs with production dependencies. |

Run `php project/configure.php --check` after upgrading the Starter Kit.
Run `php project/configure.php` to restore missing hooks on supported console
configuration files. See the [project console guide](../../project/console.md).
