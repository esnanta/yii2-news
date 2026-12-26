<?php

use yii\db\Expression;
use yii\db\Migration;
use yii\db\Query;

class m261222_120000_normalize_news_persistence extends Migration
{
    private const TABLES = [
        'article', 'article_category', 'article_attachment', 'tag',
        'author', 'author_social_account', 'office', 'office_social_account',
        'staff', 'staff_social_account', 'job_title', 'social_platform',
        'document', 'document_category',
    ];

    public function up()
    {
        $this->db->transaction(function (): void {
            foreach (self::TABLES as $name) {
                $table = '{{%' . $name . '}}';
                $this->checkRows($table, true);
            }
            foreach (self::TABLES as $name) {
                $table = '{{%' . $name . '}}';
                $this->update($table, ['is_deleted' => 0], ['is_deleted' => null]);
                $this->update($table, ['verlock' => 0], ['verlock' => null]);
                $this->update($table, ['uuid' => new Expression('UUID()')], [
                    'or', ['uuid' => null], new Expression('CHAR_LENGTH([[uuid]]) = 0'),
                ]);
                $this->update($table, ['deleted_by' => null], [
                    'is_deleted' => 0,
                    'deleted_at' => null,
                    'deleted_by' => 0,
                ]);
                $this->checkRows($table, false);
            }
        });

        // MySQL commits DDL separately. Each table's changes are applied together.
        foreach (self::TABLES as $name) {
            $table = '{{%' . $name . '}}';
            $this->execute(
                "ALTER TABLE $table
                    MODIFY [[created_at]] DATETIME NOT NULL,
                    MODIFY [[deleted_by]] INT NULL DEFAULT NULL,
                    MODIFY [[is_deleted]] INT NOT NULL DEFAULT 0,
                    MODIFY [[verlock]] BIGINT NOT NULL DEFAULT 0,
                    MODIFY [[uuid]] VARCHAR(36) NOT NULL"
            );
        }
    }

    private function checkRows(string $table, bool $allowBackfill): void
    {
        $checks = [
            'missing or zero creation timestamp' => ['or', ['created_at' => null],
                new Expression("CAST([[created_at]] AS CHAR) LIKE '0000-00-00%'")],
            'negative lock version' => ['<', 'verlock', 0],
            'invalid deletion flag' => ['not in', 'is_deleted', [0, 1]],
            'unknown deletion state with deletion audit data' => [
                'and', ['is_deleted' => null], [
                    'or', ['not', ['deleted_at' => null]], ['not in', 'deleted_by', [0]],
                ],
            ],
            'malformed UUID' => ['and', new Expression('CHAR_LENGTH([[uuid]]) > 0'), new Expression(
                "[[uuid]] NOT REGEXP '^[0-9A-Fa-f]{8}-[0-9A-Fa-f]{4}-[0-9A-Fa-f]{4}-[0-9A-Fa-f]{4}-[0-9A-Fa-f]{12}$'"
            )],
        ];
        if (!$allowBackfill) {
            $checks['incomplete backfill'] = [
                'or', ['uuid' => null], new Expression('CHAR_LENGTH([[uuid]]) = 0'),
                ['verlock' => null], ['is_deleted' => null],
            ];
        }

        foreach ($checks as $reason => $condition) {
            if ((new Query())->from($table)->where($condition)->exists($this->db)) {
                throw new RuntimeException("Cannot normalize $table: $reason. Review the affected rows.");
            }
        }

        if ((new Query())->select(new Expression('1'))->from($table)
            ->where(new Expression('CHAR_LENGTH([[uuid]]) > 0'))->groupBy(new Expression('LOWER([[uuid]])'))
            ->having(new Expression('COUNT(*) > 1'))->exists($this->db)) {
            throw new RuntimeException("Cannot normalize $table: duplicate UUIDs. Review existing references.");
        }
    }

    public function down()
    {
        echo "This migration is irreversible. Restore the pre-upgrade database backup.\n";
        return false;
    }
}
