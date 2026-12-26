<?php

namespace common\models\project;

use common\models\project\base\Tag as BaseTag;
use yii\behaviors\SluggableBehavior;
use yii\db\ActiveQuery;
use yii\db\Expression;

/**
 * Domain model. Custom rules and behavior belong here.
 */
class Tag extends BaseTag
{
    public function behaviors(): array
    {
        return [...parent::behaviors(),
            'slug' => [
                'class' => SluggableBehavior::class,
                'attribute' => 'title',
                'immutable' => true,
                'ensureUnique' => true,
                'uniqueValidator' => ['filter' => static fn (ActiveQuery $query) => $query->withDeleted()],
            ],
        ];
    }

    public static function findTagWeights(int $limit = 8): array
    {
        return static::find()->alias('weightedTag')
            ->notDeleted()
            ->withPublishedArticles()
            ->select([
                'weightedTag.title',
                'weightedTag.slug',
                'weight' => new Expression('COUNT([[publishedLink.article_id]])'),
            ])
            ->groupBy(['weightedTag.id', 'weightedTag.title', 'weightedTag.slug'])
            ->orderBy(['weight' => SORT_DESC, 'weightedTag.title' => SORT_ASC])
            ->limit($limit)
            ->asArray()
            ->all();
    }
}
