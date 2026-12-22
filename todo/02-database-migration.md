# Database Migration

**Role: WHAT TO IMPLEMENT.** Status: complete by maintainer direction. Representative legacy upgrade verification is deferred to the maintainer.

Master plan: [Starter Kit Migration](starter-kit-migration.md). Dependencies: 01.

## Requirements and scope

Audit historical migrations and actual schema/history, including migration dependencies, foreign keys, indexes and seeds. Keep original starter migrations byte-identical; move project migrations to project/db, seed, rbac and dummy by responsibility without renaming applied classes. Preserve historical execution ordering (including seed dependencies) and reconcile existing history with any project history tables already supported by dev. Add forward migrations to normalize applicable tables to generator contract: non-null created_at, UUID length 36 non-null, verlock and is_deleted non-null default 0, nullable remaining audit columns. Backfill deterministically using historical evidence; check timezone, status semantics, deleted_by=0, uniqueness and orphan rows. Keep article_tag composite key and ordinary persistence when appropriate. Do not rewrite applied migration bodies or reset data. Review upstream migrations for compatibility with altered article tables.

## Implementation checklist

- [x] Inspect current dev and relevant main/upstream source; record findings and exact refs.
- [x] Confirm prerequisites and obtain approval for this stage and any necessary scope changes.
- [x] Implement only the approved scope on dev.
- [x] Update relevant concise project documentation and override records where applicable.
- [ ] Maintainer verification against a disposable copy of the representative legacy database (deferred).

## Acceptance criteria

Fresh and legacy upgrade paths preserve rows, relationships, timestamps and history; all applicable tables satisfy generator schema validation; second migration run does not repeat operations.

## Verification plan

Use disposable MySQL databases and representative sanitized legacy data; compare counts, keys, history, schema and selected values; test migration failure/recovery and report limitations of MySQL DDL rollback.

## Migration inventory

Sources were pinned to News `dev` `a50efdc4d6fda871e3aab0db644043f9506dd82a`, News `origin/main` `a9991eeda3293b55581df55dffc6d3af2a22d127`, and starter-kit baseline `51008f1cd926b17740f36a46744fab06bbc50a58`. Paths below are relative to `common/migrations/`. All MOVE rows retain the filename, class and bytes from News main.

| Migration | Current location | Target location | Classification | Dependency or risk |
| --- | --- | --- | --- | --- |
| All 16 starter-kit DB migrations | db | db | KEEP | Seed and indexes depend on starter-kit schema. Complete these before converting News article timestamps. |
| All 3 starter-kit RBAC migrations | rbac | rbac | KEEP | Depend on the RBAC tables and base user schema. |
| `m260405_100000_widget_image` | main db | project/db | MOVE | Creates table and seeds four placeholders in the same historical migration. Needs the frontend URL alias. |
| `m260406_090000_init_content_menu_permissions` | main rbac | project/rbac | MOVE | Depends on starter-kit roles and user role constants. Missing roles cause it to skip work. |
| `m260420_100000_create_news_domain_tables` | main db | project/db | MOVE | Creates News domain schema and the composite article-tag pivot. |
| `m260420_100100_alter_article_schema_for_news` | main db | project/db | MOVE | Depends on starter-kit content tables. Converts Unix timestamps using the MySQL session timezone and adds News columns. |
| `m260420_100200_add_news_relations_and_indexes` | main db | project/db | MOVE | Requires the two prior schema migrations and clean FK and unique-key data. Its conditional removal of legacy social-platform office ownership requires review if a pending migration sees an unexpected `office_id` column. |
| `m260420_100300_seed_news_domain_defaults` | main db | project/seed | MOVE | Uses social platform `name` and `base_url` before their rename. Inserts office, platforms, categories, job titles, authors and staff in dependency order. |
| `m260420_100400_seed_news_key_storage_settings` | main db | project/seed | MOVE | Requires starter-kit key storage. |
| `m260420_100500_backfill_article_category_deleted_by` | main db | project/db | MOVE | Sets the historical active-record sentinel. Forward normalization handles it after the history is recorded. |
| `m260521_213000_seed_footer_menu_text_block` | main db | project/seed | MOVE | Requires starter-kit text widgets. |
| `m260522_120000_rename_social_platform_and_social_account_columns` | main db | project/db | MOVE | Runs after the domain seed that uses the original column names. |
| `m260524_120000_seed_footer_site_links_text_block` | main db | project/seed | MOVE | Requires starter-kit text widgets. |
| `m261222_120000_normalize_news_persistence` | New | project/db | ADD | Requires the historical schema and seeds. Applies per-table DDL after all tables pass the data preflight and backfill. |

## History and execution order

The DB runner discovers non-namespaced migrations by class basename and stores the version in `{{%system_db_migration}}`. The RBAC runner uses `{{%system_rbac_migration}}`. The default prefix is empty and `DB_TABLE_PREFIX` determines the physical names. No configured runner uses the project history names mentioned in generator exclusions.

- Fresh install. Apply the starter-kit DB migrations, then discover project DB and seed migrations jointly and sort by timestamp. Apply starter-kit RBAC, then project RBAC in a separate discovery pass using the same RBAC history. The current RBAC runner loads classes from a single path.
- Existing News. Use the same physical history tables so existing class names remain applied after relocation. Confirm that the recorded versions match the actual schema and roles before applying pending migrations.
- Existing starter kit. Preserve its history and apply pending project migrations in the same sequence. Exclude optional dummy data from automatic setup.
- Interrupted install. Compare history and schema before any retry. Old migrations can leave intermediate columns or constraints after MySQL commits DDL. A maintenance backup is needed for recovery. After a partial normalization, already generated UUIDs and backfilled values are preserved on retry. There is no reverse data migration.

Stage 03 needs joint timestamp discovery for project DB and seed paths, single-path RBAC passes, and the frontend URL alias. It must reuse the existing history tables and avoid newer migrations running against an unexpected partial schema.

## Persistence and data policies

- Versioned tables are article, article_category, article_attachment, tag, author, author_social_account, office, office_social_account, staff, staff_social_account, job_title, social_platform, document and document_category. The first three remain excluded from normal generator discovery in the current config and require direct validation.
- The pivot `article_tag` remains ordinary, keyed by `article_id, tag_id`. Widget images remain ordinary with Unix timestamps. The social accounts are domain records with their own primary keys and attributes, beyond the referenced pair.
- The new migration preserves valid creation timestamps. The historical article conversion uses `FROM_UNIXTIME` and the legacy Article model uses PHP `date()`. The generator audit template writes UTC with `gmdate()`. Historical DATETIME values carry no timezone metadata. For historical migrations that still need to run, verify the session timezone against the origin of the stored timestamps. The forward migration makes no timezone conversion. Missing and zero creation timestamps require historical evidence or an approved fallback before retry.
- The forward migration fills NULL/empty UUIDs, NULL versions with zero, and NULL deletion flags with zero where deletion audit evidence is absent. It uses MySQL `UUID()` to assign missing identifiers. It preserves valid UUIDs and nonnegative versions and rejects malformed or duplicate UUIDs, negative versions, and invalid or ambiguous deletion states. It clears `deleted_by = 0` only on active rows with no deletion timestamp, consistent with the historical sentinel backfill. It introduces no new uniqueness rule.
- Publication statuses stay untouched. News uses published `1` and draft `2`. The starter-kit model uses draft `0`. The article status default remains as stored in the starter-kit schema. Later application work must handle both stored draft conventions. Preserve author and attachment links, publication times, pins, counters, and pivot membership.

## Progress and verification results

- Ran `php -l` on all 12 project PHP migration files. Compared the original DB and RBAC directories with `git diff --exit-code 51008f1c -- common/migrations/db common/migrations/rbac` and checked the 11 relocated files against their pinned source blobs. All matched where expected.
- Ran Yii migration controllers in a temporary archived checkout against three disposable MySQL 8.0.46 schemas on a private Unix socket with prefix `lab_`. Fresh install, existing starter-kit upgrade, and synthetic News upgrade passed. Each repeat run reported no new DB or RBAC migrations and kept the same migration history.
- In the synthetic News database, first applied historical migrations at their legacy locations. Verified that existing DB and RBAC history rows kept their version and apply time, an article row kept its ID, author, status, timestamps, UUID, version, deletion audit, pin and view count, and its article-tag link remained intact. Verified that a tag received a UUID, version zero, and active state. Missing creation time and a whitespace UUID stopped preflight. The retry succeeded after supplying a known fixture timestamp and simulating a partially applied article DDL step.
- Ran the actual `validateSchema` callback directly against all 14 versioned tables in every schema. Checked the two-column pivot PK and its two foreign keys, the four widget-image seed rows, and social-platform seeds. The dummy path was excluded from all runs. Generator CLI commands remain unavailable because the module is unregistered.
- `git diff --check` passed. Stage 02 changes are confined to project migrations, project documentation, the two plans, and the focused verification script. No commits or pushes were made.
- Pending. No representative sanitized legacy database was available to verify real row counts, audit values, orphan/uniqueness anomalies, or historical timezone settings. The test server was MySQL 8.0.46. The MySQL 8.4 Docker stack remains unverified. Review any affected rows using historical evidence and obtain approval for a fallback if creation dates cannot be recovered. The maintainer approved closing implementation with this verification outstanding.

- Prepared [the console verifier](../tests/bin/verify-stage02-legacy.php) for a disposable MySQL 8.4 copy of `yii2_news_2`. PHP syntax validation passed. The maintainer will run it against the representative copy. No result from that database has been recorded.
