<?php

namespace frontend\models\search;

use common\models\project\JobTitle;
use common\models\project\Staff;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Expression;

/**
 * StaffSearch represents the model behind the search form about `common\models\project\Staff`.
 */
class StaffSearch extends Staff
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
            [['id', 'office_id', 'job_title_id', 'gender', 'status', 'size'], 'integer'],
            [['title', 'initial', 'identity_number', 'phone_number', 'address', 'base_url', 'path', 'name', 'type', 'email', 'description'], 'string'],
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
        $jobs = JobTitle::find()->select(['directory_job_id' => 'id', 'directory_job_sequence' => 'sequence']);
        $query = Staff::find()->alias('directoryStaff')
            ->leftJoin(['directoryJob' => $jobs], '[[directoryJob.directory_job_id]] = [[directoryStaff.job_title_id]]')
            ->orderBy([
                new Expression('[[directoryJob.directory_job_id]] IS NULL'),
                new Expression('[[directoryJob.directory_job_sequence]] IS NULL'),
                'directoryJob.directory_job_sequence' => SORT_ASC,
                'directoryJob.directory_job_id' => SORT_ASC,
            ]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageParam' => 'page', 'pageSizeParam' => 'per-page'],
            'sort' => ['sortParam' => 'sort', 'defaultOrder' => ['id' => SORT_ASC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'office_id' => $this->office_id,
            'job_title_id' => $this->job_title_id,
            'gender' => $this->gender,
            'status' => $this->status,
            'size' => $this->size,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'initial', $this->initial])
            ->andFilterWhere(['like', 'identity_number', $this->identity_number])
            ->andFilterWhere(['like', 'phone_number', $this->phone_number])
            ->andFilterWhere(['like', 'address', $this->address])
            ->andFilterWhere(['like', 'base_url', $this->base_url])
            ->andFilterWhere(['like', 'path', $this->path])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }
}
