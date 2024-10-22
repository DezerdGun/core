<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "fraud_controls".
 *
 * @property int $id
 * @property string $route
 * @property bool $session_availability
 * @property float $score
 * @property string|null $alerts
 * @property string $status
 * @property string|null $stop_message
 * @property int|null $stop_code
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $white_list
 */
class FraudControls extends \yii\db\ActiveRecord
{
  /**
   * {@inheritdoc}
   */
  public static function tableName()
  {
    return 'fraud_controls';
  }

  /**
   * {@inheritdoc}
   */
  public function rules()
  {
    return [
      [['route', 'session_availability', 'score', 'status'], 'required'],
      [['session_availability'], 'boolean'],
      [['score'], 'number'],
      [['alerts', 'white_list'], 'string'],
      [['stop_code'], 'default', 'value' => null],
      [['stop_code'], 'integer'],
      [['created_at', 'updated_at'], 'safe'],
      [['route', 'stop_message'], 'string', 'max' => 255],
      [['status'], 'string', 'max' => 50],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function attributeLabels()
  {
    return [
      'id' => 'ID',
      'route' => 'Route',
      'session_availability' => 'Session Availability',
      'score' => 'Score',
      'alerts' => 'Alerts',
      'status' => 'Status',
      'stop_message' => 'Stop Message',
      'stop_code' => 'Stop Code',
      'created_at' => 'Created At',
      'updated_at' => 'Updated At',
      'white_list' => 'White List',
    ];
  }
}