<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "credit_card".
 *
 * @property int $id
 * @property int $card_id
 * @property string $state
 * @property float $credit_limit
 * @property int $billing_cycle
 * @property string $next_statement_date
 * @property string $payment_due_date
 * @property int $grace_period
 * @property float $minimal_payment
 * @property float $total_payment
 * @property string|null $meta
 * @property string $created_at
 * @property string $updated_at
 */
class CreditCards extends \yii\db\ActiveRecord
{
  /**
   * {@inheritdoc}
   */
  public static function tableName()
  {
    return 'credit_card';
  }

  /**
   * {@inheritdoc}
   */
  public function rules()
  {
    return [
      [['card_id', 'credit_limit', 'billing_cycle', 'next_statement_date', 'payment_due_date', 'total_payment'], 'required'],
      [['card_id', 'billing_cycle', 'grace_period'], 'default', 'value' => null],
      [['card_id', 'billing_cycle', 'grace_period'], 'integer'],
      [['credit_limit', 'minimal_payment', 'total_payment'], 'number'],
      [['next_statement_date', 'payment_due_date', 'created_at', 'updated_at'], 'safe'],
      [['meta'], 'string'],
      [['state'], 'string', 'max' => 255],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function attributeLabels()
  {
    return [
      'id' => 'ID',
      'card_id' => 'Card ID',
      'state' => 'State',
      'credit_limit' => 'Credit Limit',
      'billing_cycle' => 'Billing Cycle',
      'next_statement_date' => 'Next Statement Date',
      'payment_due_date' => 'Payment Due Date',
      'grace_period' => 'Grace Period',
      'minimal_payment' => 'Minimal Payment',
      'total_payment' => 'Total Payment',
      'meta' => 'Meta',
      'created_at' => 'Created At',
      'updated_at' => 'Updated At',
    ];
  }
}