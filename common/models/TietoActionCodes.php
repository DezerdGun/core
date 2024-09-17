<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "tieto_action_codes".
 *
 * @property int $id
 * @property string $code
 * @property string|null $short
 * @property string|null $full
 * @property int $stop_usage
 * @property int $status_usage
 * @property string|null $translation_key
 * @property int $transaction_status
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 */
class TietoActionCodes extends \yii\db\ActiveRecord
{
  /**
   * {@inheritdoc}
   */
  public static function tableName()
  {
    return 'tieto_action_codes';
  }

  /**
   * {@inheritdoc}
   */
  public function rules()
  {
    return [
      [['code'], 'required'],
      [['stop_usage', 'status_usage', 'transaction_status'], 'default', 'value' => null],
      [['stop_usage', 'status_usage', 'transaction_status'], 'integer'],
      [['created_at', 'updated_at', 'deleted_at'], 'safe'],
      [['code', 'short', 'full', 'translation_key'], 'string', 'max' => 250],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function attributeLabels()
  {
    return [
      'ID' => 'ID',
      'Code' => 'Код',
      'Short' => 'Краткое описание',
      'Full' => 'Полное описание',
      'Stop Usage' => 'Остановка использования',
      'Status Usage' => 'Статус использования',
      'Translation Key' => 'Ключ перевода',
      'Transaction Status' => 'Статус транзакции',
      'Created At' => 'Дата создания',
      'Updated At' => 'Дата обновления',
      'Deleted At' => 'Дата удаления',
    ];
  }
}