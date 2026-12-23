<?php

namespace common\models\project\query;

use common\base\BaseQuery;
use common\models\project\Article;
use common\models\project\ArticleCategory;
use yii\db\Expression;

/**
 * Query scopes for the Article model.
 */
class ArticleQuery extends BaseQuery
{
    public function published(): static
    {
        return $this->andWhere([$this->qualify('status') => Article::STATUS_PUBLISHED])
            ->andWhere(['<=', $this->qualify('published_at'), new Expression('NOW()')]);
    }

    public function getFullArchive(): static
    {
        $publishedAt = $this->qualify('published_at');

        return $this->innerJoin(['archiveCategory' => ArticleCategory::tableName()],
            '[[archiveCategory.id]] = ' . $this->qualify('category_id'))
            ->select([
                'year' => new Expression("YEAR($publishedAt)"),
                'month' => new Expression("MONTH($publishedAt)"),
                'count' => new Expression('COUNT(*)'),
            ])
            ->published()
            ->andWhere(['archiveCategory.status' => ArticleCategory::STATUS_ACTIVE, 'archiveCategory.is_deleted' => 0])
            ->groupBy(['year', 'month'])
            ->orderBy(['year' => SORT_DESC, 'month' => SORT_DESC]);
    }
}
