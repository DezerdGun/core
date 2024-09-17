<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%tieti_action_codes}}`.
 */
class m240913_105637_create_tieti_action_codes_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
      $this->createTable('{{%tieto_action_codes}}', [
        'id' => $this->primaryKey(),
        'code' => $this->string(250)->notNull(),                 // action code
        'short' => $this->string(250)->null(),                   // short message
        'full' => $this->string(250)->null(),                    // full message
        'stop_usage' => $this->integer()->defaultValue(0)->notNull(), // stop usage (0 or 1)
        'status_usage' => $this->integer()->defaultValue(1)->notNull(), // status usage (0 or 1)
        'translation_key' => $this->string(250)->null(),          // translation key
        'transaction_status' => $this->integer()->defaultValue(1)->notNull(), // transaction status
        'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'), // created timestamp
        'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'), // updated timestamp
        'deleted_at' => $this->timestamp()->null(),              // logical deletion timestamp
      ]);
      $this->createIndex(
        'idx-tieto_action_codes-code',
        '{{%tieto_action_codes}}',
        'code'
      );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
      $this->dropIndex('idx-tieto_action_codes-code', '{{%tieto_action_codes}}');
      $this->dropTable('{{%tieto_action_codes}}');
    }
}
