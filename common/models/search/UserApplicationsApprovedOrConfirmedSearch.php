<?php

namespace common\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\UserApplicationsApprovedOrConfirmed;

/**
 * UserApplicationsApprovedOrConfirmedSearch represents the model behind the search form of `common\models\UserApplicationsApprovedOrConfirmed`.
 */
class UserApplicationsApprovedOrConfirmedSearch extends UserApplicationsApprovedOrConfirmed
{
  /**
   * {@inheritdoc}
   */
  public function rules()
  {
    return [
      [['id', 'custom_design'], 'integer'],
      [['type', 'text', 'state', 'customer', 'branch', 'operator_login', 'abs_app_id', 'create_at', 'accept_at', 'update_at', 'product_id', 'target_mfo'], 'safe'],
      [['user_id', 'branch_id'], 'number'],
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
    $query = UserApplicationsApprovedOrConfirmed::find();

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
      'user_id' => $this->user_id,
      'branch_id' => $this->branch_id,
      'create_at' => $this->create_at,
      'accept_at' => $this->accept_at,
      'update_at' => $this->update_at,
      'custom_design' => $this->custom_design,
    ]);

    $query->andFilterWhere(['ilike', 'type', $this->type])
      ->andFilterWhere(['ilike', 'text', $this->text])
      ->andFilterWhere(['ilike', 'state', $this->state])
      ->andFilterWhere(['ilike', 'customer', $this->customer])
      ->andFilterWhere(['ilike', 'branch', $this->branch])
      ->andFilterWhere(['ilike', 'operator_login', $this->operator_login])
      ->andFilterWhere(['ilike', 'abs_app_id', $this->abs_app_id])
      ->andFilterWhere(['ilike', 'product_id', $this->product_id])
      ->andFilterWhere(['ilike', 'target_mfo', $this->target_mfo]);

    return $dataProvider;
  }
}