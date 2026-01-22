<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Stud;

/**
 * StudSearch represents the model behind the search form of `common\models\Stud`.
 */
class StudSearch extends Stud
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'height'], 'integer'],
            [['last_name', 'first_name', 'group_name', 'birth_date', 'created_at', 'updated_at'], 'safe'],
            [['average_score', 'scholarship'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Stud::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'height' => $this->height,
            'birth_date' => $this->birth_date,
            'average_score' => $this->average_score,
            'scholarship' => $this->scholarship,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'last_name', $this->last_name])
            ->andFilterWhere(['like', 'first_name', $this->first_name])
            ->andFilterWhere(['like', 'group_name', $this->group_name]);

        return $dataProvider;
    }
}
