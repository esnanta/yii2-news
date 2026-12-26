<?php

namespace common\models\project\base;

use yii\db\ActiveRecord;
use common\models\project\query\ArticleTagQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%article_tag}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $article_id
 * @property int $tag_id
 * @property \common\models\project\Article|null $article
 * @property \common\models\project\Tag|null $tag
 */
class ArticleTag extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%article_tag}}';
    }

    public function rules(): array
    {
        return [
            [['article_id', 'tag_id'], 'required'],
            [['article_id', 'tag_id'], 'integer'],
            [['article_id', 'tag_id'], 'unique', 'targetAttribute' => ['article_id', 'tag_id']],
            [['article_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Article::class, 'targetAttribute' => ['article_id' => 'id']],
            [['tag_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Tag::class, 'targetAttribute' => ['tag_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'article_id' => Yii::t('common', 'Article ID'),
            'tag_id' => Yii::t('common', 'Tag ID'),
        ];
    }

    public static function find(): ArticleTagQuery
    {
        return new ArticleTagQuery(static::class);
    }

    public function getArticle(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Article::class, ['id' => 'article_id']);
    }

    public function getTag(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Tag::class, ['id' => 'tag_id']);
    }
}
