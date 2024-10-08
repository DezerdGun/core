<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%emoji_text}}`.
 */
class m241008_094735_create_emoji_text_table extends Migration
{
    /**
     * {@inheritdoc}
     */
  public function safeUp()
  {
    $this->createTable('emoji_text', [
      'id' => $this->primaryKey(),
      'text' => $this->text()->notNull(),
      'detected_emojis' => $this->text()->notNull(),
    ]);
  }

  public function safeDown()
  {
    $this->dropTable('emoji_text');
  }
}
