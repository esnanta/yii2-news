# Installation and Deployment

## 1. Overview

### 1.1 Purpose
Prepare, install and publish compatible Yii2 Starter Kit applications.

### 1.2 Directory Structure

```text
scripts/
├── README.md
├── check-tools.php
├── taskctl.local.yaml
├── taskctl.hosting.yaml
├── taskctl.project.yaml
├── local/
└── hosting/
    ├── activate-tools.sh
    ├── install-taskctl.sh
    ├── install-tools.sh
    ├── check-tools.sh
    └── ...
```

### 1.3 Script Conventions

1. Run from the repository root as a normal user.
2. Choose **one** execution alternative (Taskctl or Bash or direct commands).
3. Stop on failure. Never overwrite an existing .env.
4. Keep local Apache and hosting publication separate.
5. Keep project-specific commands in the project guide; the optional project Taskctl adapter is not reusable unchanged.

## 2. Requirements

### 2.1 Local Development

See the project's [requirements](../README.md#requirements). Local Apache setup is covered in
section 4.

### 2.2 Shared Hosting

1. PHP 8.4+, Composer 2, Node.js 24+, npm, Make and Bash.
2. Apache with rewrite and symlink support, HTTPS, a dedicated private database and DocumentRoot.
3. Use a database supported by the project, such as MySQL or PostgreSQL. The reusable
   `check-env.php` currently validates MySQL only; adapt it when using another database engine.
4. No sudo or VirtualHost installation.

## 3. Application Installation

### 3.1 Install Taskctl

Optional; use the official release or the account-local installer in section 5.1.

### 3.2 Check Tools

```bash
php scripts/check-tools.php &&
composer --version &&
node --version &&
npm --version &&
make --version
```

Verify Composer 2 and Node 24+. Verify web PHP separately.

### 3.3 Create Environment File

```bash
make env
```

Or, if Make is unavailable, copy .env.dist to .env only if .env does not exist.

### 3.4 Configure Environment

Create an empty database and dedicated user. Edit .env with actual credentials and URLs; see the project guide. Never commit .env.

### 3.5 Install, Setup and Build

Follow the [manual installation guide](../docs/installation.md#manual-installation) to install
dependencies, set up the application and build assets.

## 4. Local Development

### 4.1 Check Local Requirements

```bash
taskctl -c scripts/taskctl.local.yaml run tools:check
```

Or:

```bash
bash scripts/local/check-tools.sh
```

### 4.2 Configure Apache VirtualHost

Complete sections 3.3–3.4 and follow the
[manual installation guide](../docs/installation.md#manual-installation) first. Use one local
origin, an empty frontend base URL and /backend and /storage prefixes. Preview:

```bash
php scripts/local/render-apache.php
```

The default FPM socket follows the CLI PHP minor version. Pass an explicit /run/php/*.sock path if needed; verify its PHP version and extensions.

### 4.3 Install Apache VirtualHost

```bash
taskctl -c scripts/taskctl.local.yaml run apache:install
```

Or:

```bash
bash scripts/local/install-apache.sh
```

Or manually on Debian/Ubuntu: render the configuration, inspect it and the FPM socket, back up any existing site, then install it using the actual hostname as the site filename.

```bash
php scripts/local/render-apache.php > /tmp/local-site.conf
```

```bash
sudo a2enmod rewrite alias proxy_fcgi &&
sudo install -m 0644 /tmp/local-site.conf /etc/apache2/sites-available/local-site.conf &&
sudo a2ensite local-site.conf &&
sudo apache2ctl configtest &&
sudo systemctl reload apache2
```

Use the same filename on subsequent runs; do not enable a second site for the same hostname. Restore the previous configuration if validation fails.

### 4.4 Verify Apache Configuration

```bash
sudo apache2ctl configtest &&
sudo apache2ctl -S
```

Ensure the FPM worker can traverse the checkout path, read configuration and write runtime, assets, cache and upload directories. Use group permissions or ACLs rather than recursively granting public access.

### 4.5 Verify Application

Check frontend, backend, assets, login/logout, storage, Glide and upload/download. Confirm hidden files, test entry points and executable uploads are denied.

## 5. Shared Hosting

### 5.1 Install Taskctl

Optional:

```bash
bash scripts/hosting/install-taskctl.sh &&
source scripts/hosting/activate-tools.sh
```

Or install Taskctl manually from its official release. Skip if using direct commands.

### 5.2 Install Hosting Tools

```bash
taskctl -c scripts/taskctl.hosting.yaml run tools:install &&
source scripts/hosting/activate-tools.sh
```

Or:

```bash
bash scripts/hosting/install-tools.sh &&
source scripts/hosting/activate-tools.sh
```

Or provision PHP, Composer, Node and npm through the hosting panel. If Node.js is below 24, the installer installs Node.js 24 and bundled npm under `$HOME/.local` without replacing system tools.

#### Activate Hosting Tools

The commands above activate tools in the current Bash shell after successful installation. Hosting tasks also activate tools internally. If using the hosting panel or starting a new shell, activate account-local tools when needed:

```bash
source scripts/hosting/activate-tools.sh
```

Verify the active tools:

```bash
node --version && npm --version && composer --version
```

Repeat activation after a new SSH login if needed. Taskctl cannot change the parent shell PATH. The activation script does not modify login profiles.

### 5.3 Check Hosting Tools

```bash
taskctl -c scripts/taskctl.hosting.yaml run tools:check
```

Or:

```bash
bash scripts/hosting/check-tools.sh
```

Or activate tools as in section 5.2 and follow section 3.2.

### 5.4 Configure Environment

1. Keep the checkout at $HOME/repositories/<repository-name>.
2. Create a database and user in the hosting panel.
3. Run section 3.3 and configure production settings and actual HTTPS URLs.

```dotenv
YII_ENV=prod
YII_DEBUG=0
LINK_ASSETS=0
```

4. Install production PHP dependencies and npm build dependencies:

```bash
taskctl -c scripts/taskctl.hosting.yaml run dependencies:install
```

Or:

```bash
source scripts/hosting/activate-tools.sh &&
composer install --no-dev --prefer-dist --optimize-autoloader &&
HUSKY=0 npm ci --include=dev
```

### 5.5 Check Application Configuration

Before fresh setup:

```bash
taskctl -c scripts/taskctl.hosting.yaml run env:check-install
```

Or:

```bash
php scripts/hosting/check-env.php install
```

For a fresh installation, follow only the application setup step in the
[manual installation guide](../docs/installation.md#manual-installation), or use the project-specific setup command. For an existing installation, use section 6.3 instead. Build assets after successful setup or migration:

```bash
taskctl -c scripts/taskctl.hosting.yaml run assets:build
```

Or:

```bash
source scripts/hosting/activate-tools.sh && npm run build
```

Before publication:

```bash
php scripts/hosting/check-env.php
```

### 5.6 Deploy Application

```bash
taskctl -c scripts/taskctl.hosting.yaml run hosting:deploy
```

Or:

```bash
bash scripts/hosting/deploy.sh
```

Select a dedicated directory relative to HOME and confirm. Publication does not install dependencies, initialize or migrate the database, or configure system Apache. Bash is required for the automated publisher; without it, use the hosting panel to publish only the three web roots, configure routing from hosting/root.htaccess, render hosting/index-template.php for each application and link protected storage/source. Do not expose the private checkout.

### 5.7 Verify Application

Follow section 4.5 using HTTPS. Verify hosting PHP, private file protection and change default account passwords.

## 6. Existing Installation

### 6.1 Update Dependencies

Back up database and files, restrict access and verify target. Follow the dependency installation
steps in the [manual installation guide](../docs/installation.md#manual-installation) for local development or section 5.4 for hosting.

### 6.2 Build Assets

Follow the asset-build step in the
[manual installation guide](../docs/installation.md#manual-installation) for local development or section 5.5 for hosting.

### 6.3 Update Database

Use the project-specific upgrade command; for unmodified Starter Kit:

```bash
php console/yii migrate/up &&
php console/yii rbac-migrate/up
```

Do not run fresh setup.

### 6.4 Redeploy Application

For hosting, check the application configuration with `php scripts/hosting/check-env.php`, then follow sections 5.6–5.7. Do not repeat fresh setup or asset build if already completed. For local verify section 4.5; reinstall Apache only if its configuration changes.

## 7. Taskctl Command Reference

### 7.1 Starter Kit

| Task | Purpose |
| --- | --- |
| install | Dependencies |
| run local:build | Starter Kit setup and assets (fresh only) |

Use make env, not build:env, which overwrites .env.

### 7.2 Local Development

```bash
taskctl -c scripts/taskctl.local.yaml run tools:check
taskctl -c scripts/taskctl.local.yaml run apache:render
taskctl -c scripts/taskctl.local.yaml run apache:install
taskctl -c scripts/taskctl.local.yaml run apache:check
taskctl -c scripts/taskctl.local.yaml run apache:debug-runtime
```

Run `apache:debug-runtime` after local setup when PHP-FPM runs as `www-data`. It uses
`setfacl` to grant access to the frontend and backend debug runtime directories.

### 7.3 Shared Hosting

```bash
taskctl -c scripts/taskctl.hosting.yaml run tools:install
taskctl -c scripts/taskctl.hosting.yaml run tools:check
taskctl -c scripts/taskctl.hosting.yaml run dependencies:install
taskctl -c scripts/taskctl.hosting.yaml run assets:build
taskctl -c scripts/taskctl.hosting.yaml run env:check-install
taskctl -c scripts/taskctl.hosting.yaml run env:check
taskctl -c scripts/taskctl.hosting.yaml run hosting:deploy
```

These are references, not a single pipeline.

## 8. Reuse in Other Projects

### 8.1 Compatibility Requirements

Compatible Starter Kit layout, bootstrap, runtime versions, web assets and single-origin URL layout.

### 8.2 Copy Scripts

Copy scripts as a unit. Adapt or remove taskctl.project.yaml. Ensure storage/web/source/.htaccess contains the upload protection in hosting/source.htaccess.

### 8.3 Configure Project

Set .env, database, PHP-FPM and dedicated public target for the destination. Keep project instructions in docs/project.

### 8.4 Verify Installation

Review the rendered configuration and publisher assumptions. Test fresh installation, update and repeat publication on disposable targets.

## 9. Troubleshooting

1. Missing intl: enable it for CLI and FPM.
2. Apache 403: check directory traversal, FPM permissions and local access.
3. Apache 503: check the FPM socket and service.
4. Incorrect URLs: align the three host/base URL pairs with routing.
5. Hosting refuses existing files: review the target; never delete unrelated files to bypass validation.
6. Terminal still uses system Node.js after successful installation: run `source scripts/hosting/activate-tools.sh`, then `node --version` and `npm --version`. No reinstall is needed if the account-local tools are working.
