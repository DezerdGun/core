<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "emojis_list".
 *
 * @property int $id
 * @property string $chars
 * @property string $group
 * @property int $number
 * @property string $code
 * @property string|null $shortname
 */
class EmojisList extends \yii\db\ActiveRecord
{
  /**
   * {@inheritdoc}
   */
  public static function tableName()
  {
    return 'emojis_list';
  }

  /**
   * {@inheritdoc}
   */
  public function rules()
  {
    return [
      [['chars', 'group', 'number', 'code'], 'required'],
      [['number'], 'default', 'value' => null],
      [['number'], 'integer'],
      [['chars', 'group', 'code', 'shortname'], 'string', 'max' => 255],
      [['code'], 'unique'],
      [['number'], 'unique'],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function attributeLabels()
  {
    return [
      'id' => 'ID',
      'chars' => 'Chars',
      'group' => 'Group',
      'number' => 'Number',
      'code' => 'Code',
      'shortname' => 'Shortname',
    ];
  }
}