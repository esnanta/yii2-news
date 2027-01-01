# Testing

The repository uses Codeception 5 with Yii2. This guide describes how to prepare and run the existing suites. Run commands from the repository root unless stated otherwise.

For coding-agent instructions, see [AGENTS.md](AGENTS.md). For test design rationale, see [testing principles](../.agents/testing_principles.md).

## Suite layout

| Application | Available suites |
| --- | --- |
| common | unit |
| backend | unit, functional, acceptance |
| frontend | unit, functional, acceptance |
| api | functional |
| console | unit |

Check the root `codeception.yml` and each application's suite configuration for the suites actually enabled. Fixtures, support code, and shared application test configuration live under `tests/`. Database-backed integration tests also run within existing suites.

## Requirements

Prepare the application and install development dependencies as described in the [installation guide](../docs/installation.md). For applications using the reusable project toolkit, also follow its [installation and deployment guide](../project/README.md). Use the existing PHP, MySQL, Composer, and Codeception dependencies. Docker Compose is optional for host-based testing.

## Configure a dedicated test database

In `.env`, set the test connection independently of the development connection. For example, for a local MySQL server:

```dotenv
TEST_DB_DSN=mysql:host=localhost;port=3306;dbname=app_test
TEST_DB_USERNAME=app_test_user
TEST_DB_PASSWORD=change-me
```

Use your actual database name, account, and password. For Docker, the hostname is normally `db`; this name is not normally resolvable from the host. Confirm the effective test host, database name, account and table prefix before executing migrations or fixtures. A different DSN string alone does not prove the databases are separate.

Create the empty database if it does not exist:

```bash
mysql -u root -p -e 'CREATE DATABASE IF NOT EXISTS `app_test` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;'
mysql -u root -p -e "SHOW DATABASES LIKE 'app_test';"
```

Replace the example name with the database in `TEST_DB_DSN`. If the database account does not have creation privileges, ask the database administrator to provision it. Do not copy development or production records into it.

## Local setup and execution

For an already initialized development workspace, build actors:

```bash
vendor/bin/codecept build
```

Choose the migration procedure supported by the checkout. For applications using the reusable project toolkit, verify the managed console hooks and dedicated test connection, then use:

```bash
php tests/bin/yii project/migrate
```

Review the displayed target database before confirming. Follow the [toolkit console guide](../project/console.md) for migration order and history. For a plain Starter Kit checkout without project migrations, use the following alternative:

```bash
php tests/bin/yii migrate/up && \
php tests/bin/yii rbac-migrate/up
```

If the application uses a different migration mechanism, follow its documented test-console procedure. Do not run both alternatives unnecessarily. Setup commands may modify shared application files and do not create the empty MySQL database.

Check the configured database and RBAC migration histories when diagnosing missing tables:

```bash
php tests/bin/yii migrate/history
php tests/bin/yii rbac-migrate/history
```

Run selected suites:

```bash
vendor/bin/codecept run -c tests/common unit
php -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional
```

Append the actual test filename or relative path after the suite name to select an individual test. For functional suites, explicit PHP CLI output buffering can prevent Codeception output from interfering with Yii session cookie headers. Do not change global PHP settings. The same option applies to frontend functional tests and Docker manual execution.

Run all configured suites:

```bash
php -d output_buffering=65536 vendor/bin/codecept run
```

The standard `make test-local` shortcut builds actors, runs Starter Kit `app/setup`, and runs Codeception. Inspect the current Makefile before use; additional project migrations and an acceptance server may require separate preparation.

## Database-backed and concurrency tests

Check the applicable suite configuration before running persistence tests. Use the existing transaction mechanism where appropriate. Tests involving commits, DDL, or multiple independent connections may require explicit cleanup.

Use synthetic test-owned fixtures and a disposable database. Ensure every connection targets that database, avoid overlapping suite runs against it, and restore modified state. If execution is interrupted, inspect only the test-owned fixtures before cleanup. See [test instructions](AGENTS.md) for implementation requirements.

## Docker execution

Start the configured Docker environment and provision the intended test database using the appropriate database service and credentials.

Build actors in the console container:

```bash
docker compose exec -T console vendor/bin/codecept build
```

Apply the applicable migration procedure described above inside the same container. For example, when the project toolkit is configured:

```bash
docker compose exec console php tests/bin/yii project/migrate
```

Confirm the intended test database before applying migrations.

Run tests after database preparation and acceptance server prerequisites:

```bash
docker compose exec -T console vendor/bin/codecept run -c tests/common unit
docker compose exec -T console php -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional
```

To run all configured suites instead:

```bash
docker compose exec -T console php -d output_buffering=65536 vendor/bin/codecept run
```

The standard Starter Kit may provide shortcuts such as `make test`, `taskctl docker:tests`, and `composer run-script docker:tests`. Inspect their current definitions before use: they may provision a fixed database name, run only Starter Kit setup, or handle the acceptance server differently. Do not assume they apply custom project migrations or derive the database name from the environment.

## Acceptance tests

Check the configured acceptance suite URLs. In the standard configuration, backend and frontend acceptance suites require an HTTP server at `127.0.0.1:8080` in the environment running Codeception. The standard `make test` and `make test-local` targets do not start it.

For local execution, start the server in another terminal:

```bash
php -S 127.0.0.1:8080 -t .
```

For Docker execution, start it in the console container instead:

```bash
docker compose exec console php -S 127.0.0.1:8080 -t /app
```

Keep the server running while executing acceptance suites and stop it afterwards. Verify that the test web entry points use the dedicated test database. Never publish test entry scripts on production hosting.

## Troubleshooting

| Error | What to check |
| --- | --- |
| MySQL 2002 / `getaddrinfo for db failed` | Hostname resolution; use the appropriate host for local or Docker execution. |
| MySQL 2002 / connection refused | MySQL service, host, port, or socket. |
| MySQL 1049 / unknown database | Provision the empty test database before applying migrations. |
| MySQL 1045 / access denied | Database credentials and privileges; use an interactive password prompt for CLI commands. |
| MySQL 1146 / missing table | Effective test DSN, table prefix, and migration histories. |
| `User::identityClass must be set` | Applicable test application user component configuration. |
| `session_set_cookie_params(): Session cookie parameters cannot be changed after headers have already been sent` | Run functional tests with the explicit PHP CLI buffering option shown above. |
| `Unable to determine the path info of the current request` | Check the test request configuration and entry point; do not change deployment URLs solely to bypass a test issue. |
| HTTP connection refused at port 8080 | Start the acceptance server in the correct execution environment. |

Failure reports and screenshots are written to the output directory configured by the applicable Codeception suite. Read the first relevant exception and stack trace before modifying application code.

## Related documentation

- [Starter Kit console commands](../docs/console.md)
- [Project toolkit console commands](../project/console.md) (when installed)
- [Test agent instructions](AGENTS.md)
- [Testing principles](../.agents/testing_principles.md)

