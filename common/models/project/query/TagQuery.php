<?php

namespace common\models\project\query;

use common\base\BaseQuery;
use common\models\project\Article;
use common\models\project\ArticleTag;

/**
 * Query scopes for the Tag model.
 */
class TagQuery extends BaseQuery
{
    public function notDeleted(): static
    {
        return $this->active();
    }

    public function withPublishedArticles(): static
    {
        return $this->innerJoin(['publishedLink' => ArticleTag::tableName()],
            '[[publishedLink.tag_id]] = ' . $this->qualify('id'))
            ->innerJoin(['publishedArticle' => Article::tableName()],
                '[[publishedArticle.id]] = [[publishedLink.article_id]]')
            ->andWhere(['publishedArticle.is_deleted' => 0, 'publishedArticle.status' => Article::STATUS_PUBLISHED])
            ->andWhere(['<=', 'publishedArticle.published_at', date('Y-m-d H:i:s')]);
    }
}
