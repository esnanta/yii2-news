# Yii2 News installation

Use the [reusable installation guide](../../scripts/README.md) for tool setup and publication.

## 1. Local installation

1. Clone the development branch and create the environment.

```bash
git clone --branch dev https://github.com/esnanta/yii2-news.git &&
cd yii2-news &&
make env
```

2. Create an empty local MySQL database and user. Edit .env; replace the Docker URL assignments rather than adding duplicate keys.

```dotenv
DB_DSN=mysql:host=127.0.0.1;port=3306;dbname=news
DB_USERNAME=news_user
DB_PASSWORD=change-me

FRONTEND_HOST_INFO=http://news.localhost
FRONTEND_BASE_URL=
BACKEND_HOST_INFO=http://news.localhost
BACKEND_BASE_URL=/backend
STORAGE_HOST_INFO=http://news.localhost
STORAGE_BASE_URL=/storage
LINK_ASSETS=0
```

The API is not published by the local Apache site. Keep API and SMTP settings appropriate to the local environment.

3. Install dependencies (PHP 8.4+, Node 24+).

```bash
taskctl install
```

Or:

```bash
composer install &&
npm ci
```

4. Initialize News on the empty database.

```bash
taskctl -c scripts/taskctl.project.yaml run project:setup
```

Or:

```bash
php console/yii project/setup
```

5. Build assets and install local Apache.

```bash
npm run build &&
taskctl -c scripts/taskctl.local.yaml run apache:install
```

Or:

```bash
npm run build &&
bash scripts/local/install-apache.sh
```

For manual Apache setup see section 4.3 of the reusable guide.

6. Verify frontend at http://news.localhost/, backend at http://news.localhost/backend/ and storage through an actual file or Glide URL under http://news.localhost/storage/. Verify login and logout in both apps.

## 2. Existing installation

Back up the database and files; verify the target. Update dependencies and build assets as needed.

```bash
taskctl -c scripts/taskctl.project.yaml run project:migrate
```

Or:

```bash
php console/yii project/migrate
```

To add Apache to an existing local installation, configure the URLs and run only `apache:install`.

### Migration recovery

Before applying migrations, pause application writes and back up the database, including both migration history tables, and the uploaded files. Check that the database, table prefix, schema, and migration history match the intended installation.

MySQL can commit schema changes individually. If a migration fails during a schema change, compare the affected tables and migration history with the expected state before retrying. Resolve invalid legacy values using the source records. Restore the pre-upgrade backup if the schema and history cannot be reconciled safely. See the [project console commands](console.md) for migration order and history table names.

## 3. Shared hosting

Follow section 5 of the reusable guide. Use its hosting `dependencies:install` and `assets:build` tasks, or the documented direct commands with `source scripts/hosting/activate-tools.sh`. Use project/setup for a fresh News database and project/migrate for an existing database. Publish only after successful migration and asset build. No local Apache tasks on hosting.
