<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%credit_card_requests}}`.
 */
class m250410_100216_create_credit_card_requests_table extends Migration
{
  /**
   * {@inheritdoc}
   */
  public function safeUp()
  {
    $this->createTable('{{%credit_card_requests}}', [
      'id' => $this->primaryKey(),
      'card_id' => $this->string(255)->notNull(),
      'state' => $this->string(255)->notNull(),
      'credit_limit' => $this->integer(10)->defaultValue(0),
      'description' => $this->string(255),
      'meta' => $this->text(),
      'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
      'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
    ]);

    $this->createIndex(
      'credit_card_request_card_id',
      '{{%credit_card_requests}}',
      'card_id'
    );
  }

  /**
   * {@inheritdoc}
   */
  public function safeDown()
  {
    $this->dropTable('{{%credit_card_requests}}');
  }
}