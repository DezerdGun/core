<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "users_applications".
 *
 * @property int $id
 * @property string|null $type
 * @property string|null $text
 * @property string|null $state
 * @property float|null $user_id
 * @property string|null $customer
 * @property string|null $branch
 * @property string|null $operator_login
 * @property float|null $branch_id
 * @property string|null $abs_app_id
 * @property string|null $create_at
 * @property string|null $accept_at
 * @property string|null $update_at
 * @property int|null $custom_design
 * @property string|null $product_id
 * @property string|null $target_mfo
 */
class UserApplicationsApprovedOrConfirmed extends \yii\db\ActiveRecord
{
  /**
   * {@inheritdoc}
   */
  public static function tableName()
  {
    return 'users_applications';
  }

  /**
   * {@inheritdoc}
   */
  public function rules()
  {
    return [
      [['text'], 'string'],
      [['user_id', 'branch_id'], 'number'],
      [['create_at', 'accept_at', 'update_at'], 'safe'],
      [['custom_design'], 'default', 'value' => null],
      [['custom_design'], 'integer'],
      [['type', 'state', 'abs_app_id', 'product_id'], 'string', 'max' => 20],
      [['customer'], 'string', 'max' => 10],
      [['branch'], 'string', 'max' => 6],
      [['operator_login'], 'string', 'max' => 40],
      [['target_mfo'], 'string', 'max' => 45],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function attributeLabels()
  {
    return [
      'id' => 'ID',
      'type' => 'Тип',
      'text' => 'Текст',
      'state' => 'Статус',
      'user_id' => 'ID пользователя',
      'customer' => 'Клиент',
      'branch' => 'Филиал',
      'operator_login' => 'Логин оператора',
      'branch_id' => 'ID филиала',
      'abs_app_id' => 'ID приложения ABS',
      'create_at' => 'Дата создания',
      'accept_at' => 'Дата принятия',
      'update_at' => 'Дата обновления',
      'custom_design' => 'Индивидуальный дизайн',
      'product_id' => 'ID продукта',
      'target_mfo' => 'Целевое МФО',
    ];
  }
}