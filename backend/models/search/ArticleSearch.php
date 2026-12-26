<?php

namespace backend\models\search;

use common\models\project\Article;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class ArticleSearch extends Article
{
    use ProjectSearchTrait;

    public $tag;

    public function rules(): array
    {
        return [
            [['id', 'author_id', 'category_id', 'created_by', 'updated_by', 'is_pinned'], 'integer'],
            ['status', 'in', 'range' => array_keys(Article::statuses())],
            [['published_at', 'created_at', 'updated_at', 'slug', 'title', 'body', 'tag'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with a search query applied.
     * @param mixed $params
     * @return ActiveDataProvider
     * @throws \Exception
     */
    public function search($params)
    {
        $query = Article::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $publishedAt = $this->normalizeDate($this->published_at); // hasil: Y-m-d atau null
        if (null !== $publishedAt) {
            $start = $publishedAt.' 00:00:00';
            $end = (new \DateTime($publishedAt))->modify('+1 day')->format('Y-m-d').' 00:00:00';

            $query->andWhere(['>=', '{{%article}}.[[published_at]]', $start]);
            $query->andWhere(['<', '{{%article}}.[[published_at]]', $end]);
        }

        $createdAt = $this->normalizeDate($this->created_at);
        $updatedAt = $this->normalizeDate($this->updated_at);

        $query->andFilterWhere([
            '{{%article}}.[[id]]' => $this->id,
            '{{%article}}.[[author_id]]' => $this->author_id,
            '{{%article}}.[[category_id]]' => $this->category_id,
            '{{%article}}.[[created_by]]' => $this->created_by,
            '{{%article}}.[[updated_by]]' => $this->updated_by,
            '{{%article}}.[[status]]' => $this->status,
            '{{%article}}.[[is_pinned]]' => $this->is_pinned,
        ]);

        $query->andFilterWhere(['DATE({{%article}}.[[published_at]])' => $publishedAt]);
        $query->andFilterWhere(['DATE({{%article}}.[[created_at]])' => $createdAt]);
        $query->andFilterWhere(['DATE({{%article}}.[[updated_at]])' => $updatedAt]);

        $query->andFilterWhere(['like', '{{%article}}.[[slug]]', $this->slug])
            ->andFilterWhere(['like', '{{%article}}.[[title]]', $this->title])
            ->andFilterWhere(['like', '{{%article}}.[[body]]', $this->body])
        ;

        if (!empty($this->tag)) {
            $query->joinWith(['tags' => static fn ($tag) => $tag->andOnCondition(['{{%tag}}.[[is_deleted]]' => 0])], false);
            $query->andWhere([
                'or',
                ['like', '{{%tag}}.[[title]]', $this->tag],
                ['like', '{{%tag}}.[[slug]]', $this->tag],
            ]);
            $query->groupBy('{{%article}}.[[id]]');
        }

        return $dataProvider;
    }

    private function normalizeDate(?string $date): ?string
    {
        if (empty($date)) {
            return null;
        }

        $normalizedDate = str_replace('/', '-', $date);
        $parsed = \DateTime::createFromFormat('d-m-Y', $normalizedDate);

        return $parsed ? $parsed->format('Y-m-d') : $date;
    }
}
