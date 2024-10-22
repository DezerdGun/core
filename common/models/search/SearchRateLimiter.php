<?php

namespace common\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\RateLimiter;

/**
 * SearchRateLimiter represents the model behind the search form of `common\models\RateLimiter`.
 */
class SearchRateLimiter extends RateLimiter
{
  /**
   * {@inheritdoc}
   */
  public function rules()
  {
    return [
      [['ID', 'TOTAL_REQUESTS', 'MAX_REQUEST', 'EXPIRE_TTL'], 'integer'],
      [['CLASS', 'METHOD', 'CREATED_AT', 'UPDATED_AT', 'DELETED_AT'], 'safe'],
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
    $query = RateLimiter::find();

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
      'ID' => $this->ID,
      'TOTAL_REQUESTS' => $this->TOTAL_REQUESTS,
      'MAX_REQUEST' => $this->MAX_REQUEST,
      'EXPIRE_TTL' => $this->EXPIRE_TTL,
      'CREATED_AT' => $this->CREATED_AT,
      'UPDATED_AT' => $this->UPDATED_AT,
      'DELETED_AT' => $this->DELETED_AT,
    ]);

    $query->andFilterWhere(['ilike', 'CLASS', $this->CLASS])
      ->andFilterWhere(['ilike', 'METHOD', $this->METHOD]);

    return $dataProvider;
  }
}