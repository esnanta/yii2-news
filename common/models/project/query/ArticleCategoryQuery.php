<?php

namespace common\models\project\query;

use common\base\BaseQuery;
use common\models\project\Article;
use common\models\project\ArticleCategory;
use yii\db\Expression;

/**
 * Query scopes for the ArticleCategory model.
 */
class ArticleCategoryQuery extends BaseQuery
{
    public function active(): static
    {
        return parent::active()->andWhere([$this->qualify('status') => ArticleCategory::STATUS_ACTIVE]);
    }

    public function noParents(): static
    {
        return $this->andWhere([$this->qualify('parent_id') => null]);
    }

    public function getCategoriesUsage(): static
    {
        [, $alias] = $this->getTableNameAndAlias();

        return $this->innerJoin(['usageArticle' => Article::tableName()],
            '[[usageArticle.category_id]] = ' . $this->qualify('id'))
            ->select(["$alias.*", 'articlesCount' => new Expression('COUNT(*)')])
            ->andWhere(['usageArticle.status' => Article::STATUS_PUBLISHED, 'usageArticle.is_deleted' => 0])
            ->andWhere(['<=', 'usageArticle.published_at', date('Y-m-d H:i:s')])
            ->active()
            ->groupBy($this->qualify('id'))
            ->orderBy([$this->qualify('title') => SORT_ASC]);
    }
}
