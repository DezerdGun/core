<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "rate_limiter".
 *
 * @property int $ID
 * @property string $CLASS
 * @property string $METHOD
 * @property int|null $TOTAL_REQUESTS
 * @property int $MAX_REQUEST
 * @property int $EXPIRE_TTL
 * @property string $CREATED_AT
 * @property string $UPDATED_AT
 * @property string|null $DELETED_AT
 */
class RateLimiter extends \yii\db\ActiveRecord
{
  /**
   * {@inheritdoc}
   */
  public static function tableName()
  {
    return 'rate_limiter';
  }

  /**
   * {@inheritdoc}
   */
  public function rules()
  {
    return [
      [['CLASS', 'METHOD', 'MAX_REQUEST', 'EXPIRE_TTL'], 'required'],
      [['TOTAL_REQUESTS', 'MAX_REQUEST', 'EXPIRE_TTL'], 'default', 'value' => null],
      [['TOTAL_REQUESTS', 'MAX_REQUEST', 'EXPIRE_TTL'], 'integer'],
      [['CREATED_AT', 'UPDATED_AT', 'DELETED_AT'], 'safe'],
      [['CLASS', 'METHOD'], 'string', 'max' => 255],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function attributeLabels()
  {
    return [
      'ID' => 'ID',
      'CLASS' => 'Класс',
      'METHOD' => 'Метод',
      'TOTAL_REQUESTS' => 'Всего запросов',
      'MAX_REQUEST' => 'Максимальный запрос',
      'EXPIRE_TTL' => 'Время жизни (TTL)',
      'CREATED_AT' => 'Создано',
      'UPDATED_AT' => 'Обновлено',
      'DELETED_AT' => 'Удалено',
    ];
  }
}