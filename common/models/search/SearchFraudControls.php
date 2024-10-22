<?php

namespace common\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\FraudControls;

/**
 * SearchFraudControls represents the model behind the search form of `common\models\FraudControls`.
 */
class SearchFraudControls extends FraudControls
{
  /**
   * {@inheritdoc}
   */
  public function rules()
  {
    return [
      [['id', 'stop_code'], 'integer'],
      [['route', 'alerts', 'status', 'stop_message', 'created_at', 'updated_at', 'white_list'], 'safe'],
      [['session_availability'], 'boolean'],
      [['score'], 'number'],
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
    $query = FraudControls::find();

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
      'session_availability' => $this->session_availability,
      'score' => $this->score,
      'stop_code' => $this->stop_code,
      'created_at' => $this->created_at,
      'updated_at' => $this->updated_at,
    ]);

    $query->andFilterWhere(['ilike', 'route', $this->route])
      ->andFilterWhere(['ilike', 'alerts', $this->alerts])
      ->andFilterWhere(['ilike', 'status', $this->status])
      ->andFilterWhere(['ilike', 'stop_message', $this->stop_message])
      ->andFilterWhere(['ilike', 'white_list', $this->white_list]);

    return $dataProvider;
  }
}