<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "emoji_text".
 *
 * @property int $id
 * @property string $text
 * @property string $detected_emojis
 */
class EmojiText extends \yii\db\ActiveRecord
{
  /**
   * {@inheritdoc}
   */
  public static function tableName()
  {
    return 'emoji_text';
  }

  /**
   * {@inheritdoc}
   */
  public function rules()
  {
    return [
      [['text', 'detected_emojis'], 'required'],
      [['text', 'detected_emojis'], 'string'],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function attributeLabels()
  {
    return [
      'id' => 'ID',
      'text' => 'Text',
      'detected_emojis' => 'Detected Emojis',
    ];
  }
}