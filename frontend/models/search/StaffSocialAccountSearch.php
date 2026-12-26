<?php

namespace frontend\models\search;

use common\models\project\StaffSocialAccount;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * StaffSocialAccountSearch represents the model behind the search form about `common\models\project\StaffSocialAccount`.
 */
class StaffSocialAccountSearch extends StaffSocialAccount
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
            [['id', 'office_id', 'staff_id', 'platform_id', 'is_primary', 'is_visible', 'sequence'], 'integer'],
            [['title', 'profile_url', 'description'], 'string'],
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
        $query = StaffSocialAccount::find();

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
            'staff_id' => $this->staff_id,
            'platform_id' => $this->platform_id,
            'is_primary' => $this->is_primary,
            'is_visible' => $this->is_visible,
            'sequence' => $this->sequence,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'profile_url', $this->profile_url])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }
}
