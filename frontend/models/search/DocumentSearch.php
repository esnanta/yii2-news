<?php

namespace frontend\models\search;

use common\models\project\Document;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * DocumentSearch represents the model behind the search form about `common\models\project\Document`.
 */
class DocumentSearch extends Document
{
    public function behaviors(): array
    {
        return [];
    }

    public function safeAttributes(): array
    {
        return Model::safeAttributes();
    }

    public function rules(): array
    {
        return [
            [['id', 'office_id', 'is_visible', 'category_id', 'document_type', 'size', 'view_count', 'download_count'], 'integer'],
            [['title', 'date_issued', 'base_url', 'path', 'name', 'type', 'description'], 'string'],
        ];
    }

    public function scenarios(): array
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied.
     */
    public function search(array $params): ActiveDataProvider
    {
        $query = Document::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'office_id' => $this->office_id,
            'is_visible' => $this->is_visible,
            'category_id' => $this->category_id,
            'document_type' => $this->document_type,
            'date_issued' => $this->date_issued,
            'size' => $this->size,
            'view_count' => $this->view_count,
            'download_count' => $this->download_count,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'base_url', $this->base_url])
            ->andFilterWhere(['like', 'path', $this->path])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }
}
