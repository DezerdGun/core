<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%emojis_list}}`.
 */
class m241010_050032_create_emojis_list_table extends Migration
{
  /**
   * {@inheritdoc}
   */
  public function safeUp()
  {
    $this->createTable('{{%emojis_list}}', [
      'id' => $this->primaryKey(),
      'chars' => $this->string(255)->notNull(),
      'group' => $this->string(255)->notNull(),
      'number' => $this->integer()->unique()->notNull(),
      'code' => $this->string(255)->unique()->notNull(),
      'shortname' => $this->string(255),
      'status' => $this->integer()->notNull(),
    ]);

    // Insert JSON data into the table
    $this->batchInsert('{{%emojis_list}}', ['chars', 'group', 'number', 'code', 'shortname', 'status'], [
      ['🏴󠁧󠁢󠁥󠁮󠁧󠁿', 'Flags', 1807, 'U+1F3F4 U+E0067 U+E0062 U+E0065 U+E006E U+E0067 U+E007F', 'flag: England',1],
      ['🏴󠁧󠁢󠁳󠁣󠁴󠁿', 'Flags', 1808, 'U+1F3F4 U+E0067 U+E0062 U+E0073 U+E0063 U+E0074 U+E007F', 'flag: Scotland',1],
      ['󠁧󠁢󠁷󠁬󠁳󠁿🏴󠁧󠁢󠁷󠁬󠁳󠁿', 'Flags', 1809, 'U+1F3F4 U+E0067 U+E0062 U+E0077 U+E006C U+E0073 U+E007F', 'flag: Wales',1],
    ]);
  }

  /**
   * {@inheritdoc}
   */
  public function safeDown()
  {
    $this->dropTable('{{%emojis_list}}');
  }
}
