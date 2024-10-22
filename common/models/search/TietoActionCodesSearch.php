<?php

namespace common\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\TietoActionCodes;

/**
 * TietoActionCodesSearch represents the model behind the search form of `common\models\TietoActionCodes`.
 */
class TietoActionCodesSearch extends TietoActionCodes
{
  /**
   * {@inheritdoc}
   */
  public function rules()
  {
    return [
      [['id', 'stop_usage', 'status_usage', 'transaction_status'], 'integer'],
      [['code', 'short', 'full', 'translation_key', 'created_at', 'updated_at', 'deleted_at'], 'safe'],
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
    $query = TietoActionCodes::find();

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
      'stop_usage' => $this->stop_usage,
      'status_usage' => $this->status_usage,
      'transaction_status' => $this->transaction_status,
      'created_at' => $this->created_at,
      'updated_at' => $this->updated_at,
      'deleted_at' => $this->deleted_at,
    ]);

    $query->andFilterWhere(['ilike', 'code', $this->code])
      ->andFilterWhere(['ilike', 'short', $this->short])
      ->andFilterWhere(['ilike', 'full', $this->full])
      ->andFilterWhere(['ilike', 'translation_key', $this->translation_key]);

    return $dataProvider;
  }
}