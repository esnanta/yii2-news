# Project migrations

The original starter-kit migrations live in `common/migrations/db/` and `common/migrations/rbac/`. Project schema and data transformations live in `project/db/`, required data and settings in `project/seed/`, and project permissions in `project/rbac/`. Optional demo data belongs in `project/dummy/`, which currently contains no migrations.

Use the configured database prefix and existing `system_db_migration` and `system_rbac_migration` histories. Run the starter-kit DB migrations, then consider the project DB and seed directories together in migration timestamp order. Run starter-kit RBAC before project RBAC. The console currently discovers only the original directories. The [Stage 02 plan](../../todo/02-database-migration.md) records the ordering requirements for console integration.

Versioned News content and domain tables use an auto-incrementing `id`, audit columns, a 36-character UUID, and zero-default `verlock` and `is_deleted`. The article-tag pivot retains its composite key. Widget images retain their existing integer timestamps and ordinary persistence.

Take a database backup including both history tables and pause application writes before an upgrade. Check that the configured database, prefix, current schema and history agree. The normalization migration stops on missing creation timestamps, ambiguous deletion states, negative versions, and malformed or duplicate UUIDs. Resolve these cases using source records and preserve externally used identifiers. The migration leaves valid historical timestamps in their stored time convention.

MySQL can commit each schema change independently. If normalization stops during DDL, compare the affected schema with the expected legacy and normalized definitions before retrying. Its backfills preserve already populated values. A failure in a historical migration needs separate reconciliation because those migrations can leave incomplete DDL. Restore the pre-upgrade backup for rollback or when schema and history cannot be reconciled safely.
