# Installation and Deployment

## 1. Overview

This guide covers installation, deployment, and updates for Yii2 Starter Kit-based applications.
For the original Yii2 Starter Kit procedures, see [Starter Kit installation](../docs/installation.md).
The clone commands use the Starter Kit as an example. For an existing application, use its repository, intended branch or release, and checkout directory. Ensure the checkout contains this `project/` toolkit before running its commands.

Run commands from the repository root using either **Taskctl** (requires prior installation) or the direct commands. Use `taskctl.local.yaml` for local development and `taskctl.hosting.yaml` for shared hosting.

## 2. Requirements

- PHP 8.4+, Composer 2, Node.js 24+, npm, Git, Make and Bash.
- MySQL 8.4+ with a dedicated database and user.
- PHP extensions: `intl`, `gd`, `pdo_mysql`, `fileinfo`, and `zip`.
- Local: Apache on Debian/Ubuntu, PHP-FPM, rewrite/alias support and sudo for
  Apache administration. Install Taskctl from its official release if desired.
- Shared hosting: HTTPS, Apache with rewrite and symlink support, dedicated
  DocumentRoot and PHP 8.4+ for both CLI and web. No sudo or system VirtualHost setup.

## 3. Console Configuration

```bash
php project/configure.php
php project/configure.php --check
```

For a read-only preview, run `php project/configure.php --dry-run`. Configuration
installs the two console hooks. The check verifies those hooks and looks for the
files required by the active generator persistence contract. Provision that
foundation separately. Use the Yii console for setup and migrations.

## 4. Local Development

### Prepare Application

For a new local installation, clone the Starter Kit or substitute your application's repository and directory.

```bash
# example use taskctl
git clone --branch dev https://github.com/esnanta/yii2-news.git &&
cd yii2-news &&
taskctl -c project/taskctl.local.yaml run tools:check &&
make env
```

Or

```bash
# example use bash
git clone --branch dev https://github.com/esnanta/yii2-news.git &&
cd yii2-news &&
bash project/local/check-tools.sh &&
make env
```

### Configure Environment (env)

Ensure that both production and test databases exist and match the database settings in `.env`. Adjust the environment settings to match your local system configuration:

```dotenv
YII_DEBUG=true
YII_ENV=dev
APP_MAINTENANCE=0
LINK_ASSETS=true

DB_DSN=mysql:host=127.0.0.1;port=3306;dbname=app_db
DB_USERNAME=your_user_name
DB_PASSWORD=change-me
DB_TABLE_PREFIX=
DB_CHARSET=utf8mb4

# Single domain example
FRONTEND_HOST_INFO=http://app.localhost
FRONTEND_BASE_URL=
BACKEND_HOST_INFO=http://app.localhost
BACKEND_BASE_URL=/backend
STORAGE_HOST_INFO=http://app.localhost
STORAGE_BASE_URL=/storage
```

### Install and Build Application

Use only on a fresh, empty database.

```bash
taskctl install &&
taskctl -c project/taskctl.local.yaml run project:configure &&
taskctl -c project/taskctl.local.yaml run project:check &&
taskctl -c project/taskctl.local.yaml run project:setup &&
npm run build
```

Or

```bash
composer install &&
npm ci &&
php project/configure.php &&
php project/configure.php --check &&
php console/yii project/setup &&
npm run build
```

The [`project/setup`](console.md) command includes all Starter Kit
[`app/setup`](../docs/console.md) operations and additional project migrations.
Together with `npm run build`, it replaces the Starter Kit
[`local:build`](../taskctl.yaml) task.

For the original `app/setup` installation procedure, see the
[Yii2 Starter Kit installation guide](../docs/installation.md#manual-installation).

### Configure Apache VirtualHost

Configure and enable an Apache VirtualHost based on your `.env`
settings and directory location.

```bash
taskctl -c project/taskctl.local.yaml run apache:configure-virtual-host
```

Or

```bash
bash project/local/configure-virtual-host.sh
```

Review the generated hostname, directory paths, and PHP-FPM socket,
then confirm to apply the configuration. Apache and PHP-FPM must already
be installed. The script validates the configuration and reloads Apache.

#### Optional: Preview Configuration

To preview the VirtualHost without applying the configuration:

```bash
taskctl -c project/taskctl.local.yaml run apache:render
```

Or

```bash
php project/local/render-virtual-host.php
```

By default, the PHP-FPM socket matches the PHP CLI major and minor version.

### Verify Application

Open :
- http://app.localhost/
- http://app.localhost/backend/

Storage using an actual file under http://app.localhost/storage/.

See [default accounts](../docs/installation.md#default-accounts) for initial login credentials.


#### Troubleshooting: Yii2 Debug Toolbar Permissions

In the development environment (`YII_ENV=dev` and `YII_DEBUG=true`),
the Yii2 Debug Toolbar may not appear or may report permission errors
after configuring the Apache VirtualHost.

This known issue can occur when PHP-FPM runs as `www-data` without
write access to the debug runtime directories.

To fix the directory permissions (requires `setfacl`):

```bash
taskctl -c project/taskctl.local.yaml run apache:fix-debug-toolbar-permissions
```

Or

```bash
bash project/local/fix-debug-toolbar-permissions.sh
```

Refresh the application and verify that the Yii2 Debug Toolbar appears
at the bottom of the page.

## 5. Shared Hosting

### Prepare Application

Keep the checkout private, outside the DocumentRoot. For production, use the approved release of the target application.

```bash
# example
mkdir -p "$HOME/repositories" &&
cd "$HOME/repositories" &&
git clone --branch main https://github.com/esnanta/yii2-news.git &&
cd yii2-news
```

For an existing checkout, enter its directory instead.

### Prepare Hosting Environment

Ensure PHP 8.4+, the required PHP extensions, and Make are available
through your hosting provider.

#### Install Taskctl (Optional)

Skip this step if Taskctl is already available or you prefer Bash.

```bash
bash project/hosting/install-taskctl.sh &&
source project/hosting/activate-tools.sh
```

#### Install Composer, Node.js and npm

Install missing or unsuitable build tools under `$HOME/.local` without
replacing system tools. Skip this step if Composer 2, Node.js 24+, and npm
are already available through your hosting provider. An existing incompatible
Composer version must be resolved manually.

```bash
taskctl -c project/taskctl.hosting.yaml run tools:install-build-tools
```

Or

```bash
bash project/hosting/install-build-tools.sh
```

#### Verify Hosting Tools

Activate and verify the required CLI tools.

```bash
source project/hosting/activate-tools.sh &&
taskctl -c project/taskctl.hosting.yaml run tools:check
```

Or

```bash
source project/hosting/activate-tools.sh &&
bash project/hosting/check-tools.sh
```

Run `source project/hosting/activate-tools.sh` after each new SSH login
if you use tools installed under `$HOME/.local`. This updates the current
shell's PATH without modifying login profiles.

### Configure Environment

Create an empty MySQL database and dedicated user through the hosting panel.

```bash
make env
```

If Make is unavailable, use `test -f .env || cp .env.dist .env` instead.
Edit `.env`, replacing the existing URL assignments with the actual HTTPS URLs
and database credentials.

```dotenv
YII_ENV=prod
YII_DEBUG=0
LINK_ASSETS=0

DB_DSN=mysql:host=localhost;dbname=app_db
DB_USERNAME=app_user
DB_PASSWORD=change-me

FRONTEND_HOST_INFO=https://app.example.com
FRONTEND_BASE_URL=
BACKEND_HOST_INFO=https://app.example.com
BACKEND_BASE_URL=/backend
STORAGE_HOST_INFO=https://app.example.com
STORAGE_BASE_URL=/storage
```

Configure real SMTP and email settings as appropriate. Keep the checkout and
.env private. The API is not published.

### Install and Build Application

For a fresh installation with an empty database:

```bash
taskctl -c project/taskctl.hosting.yaml run dependencies:install &&
taskctl -c project/taskctl.hosting.yaml run env:check-install &&
taskctl -c project/taskctl.hosting.yaml run project:configure &&
taskctl -c project/taskctl.hosting.yaml run project:check &&
taskctl -c project/taskctl.hosting.yaml run project:setup &&
taskctl -c project/taskctl.hosting.yaml run assets:build &&
taskctl -c project/taskctl.hosting.yaml run env:check
```

Or

```bash
source project/hosting/activate-tools.sh &&
composer install --no-dev --prefer-dist --optimize-autoloader &&
HUSKY=0 npm ci --include=dev &&
php project/hosting/check-env.php install &&
php project/configure.php &&
php project/configure.php --check &&
php console/yii project/setup &&
npm run build &&
php project/hosting/check-env.php
```

PHP development dependencies are excluded; npm build dependencies are
required. For an existing database, use the update procedure instead.

### Deploy Application

```bash
taskctl -c project/taskctl.hosting.yaml run hosting:deploy
```

Or

```bash
bash project/hosting/deploy.sh
```

When prompted, enter the DocumentRoot according to your domain configuration. For example:

- `/public_html` — primary domain.
- `/public_html/app` — subdirectory of the primary domain.
- `/app.example.com` — subdomain.

Ensure the entered path matches the DocumentRoot configured in your hosting panel. 

### Verify Application

Verify the following after deployment:

- HTTPS access to frontend, backend, storage/Glide, and web assets.
- Login/logout and file uploads/downloads.

**Important:** Immediately change all default account passwords before allowing public access.

## 6. Update Existing Installation

Back up the database before updating.

### Local Development

```bash
taskctl -c project/taskctl.local.yaml run tools:check &&
taskctl install &&
taskctl -c project/taskctl.local.yaml run project:configure &&
taskctl -c project/taskctl.local.yaml run project:check &&
php console/yii app/set-keys &&
taskctl -c project/taskctl.local.yaml run project:migrate &&
npm run build
```

Or

```bash
bash project/local/check-tools.sh &&
composer install &&
npm ci &&
php project/configure.php &&
php project/configure.php --check &&
php console/yii app/set-keys &&
php console/yii project/migrate &&
npm run build
```

The `app/set-keys` command replaces only `<generated_key>` placeholders, preserving existing keys.

### Shared Hosting

```bash
taskctl -c project/taskctl.hosting.yaml run tools:check &&
taskctl -c project/taskctl.hosting.yaml run dependencies:install &&
taskctl -c project/taskctl.hosting.yaml run env:check-install &&
taskctl -c project/taskctl.hosting.yaml run project:configure &&
taskctl -c project/taskctl.hosting.yaml run project:check &&
php console/yii app/set-keys &&
taskctl -c project/taskctl.hosting.yaml run project:migrate &&
taskctl -c project/taskctl.hosting.yaml run assets:build &&
taskctl -c project/taskctl.hosting.yaml run env:check
```

Or

```bash
source project/hosting/activate-tools.sh &&
bash project/hosting/check-tools.sh &&
composer install --no-dev --prefer-dist --optimize-autoloader &&
HUSKY=0 npm ci --include=dev &&
php project/hosting/check-env.php install &&
php project/configure.php &&
php project/configure.php --check &&
php console/yii app/set-keys &&
php console/yii project/migrate &&
npm run build &&
php project/hosting/check-env.php
```

If tool versions are insufficient, stop and follow [Prepare Hosting Environment](#prepare-hosting-environment) before continuing.

### Migration Recovery

If migration fails, check the database schema and migration history before retrying. Correct invalid data or restore the backup if recovery is unsafe.

See [project console commands](console.md) for migration order and history tables.

## 7. Reuse in Other Projects

1. Copy `project/` into a compatible Yii2 Starter Kit checkout.
2. Review the [migration settings](console/config/migration.php), [generator settings](modules/generator/config/generator.php), and Taskctl tasks for the target project. Configure its environment, database, and web hosting.
3. Install and verify the console hooks with the [configuration commands](#3-console-configuration).

Remove or replace `project/console/controllers/DummyController.php` for the target project. The `dummy` route is available only in dev/test when the controller exists. Use compatible models, datasets and assets.

Install Composer development dependencies if you need the [generator](modules/generator/README.md).
On shared hosting, keep the checkout private and preserve the upload protections
when adapting deployment.
