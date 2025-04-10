<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%creadit_card}}`.
 */
class m250218_123136_create_creadit_card_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%creadit_card}}', [
          'id' => $this->primaryKey(),
          'card_id' => $this->integer()->notNull(),
          'state' => $this->string(255)->notNull()->defaultValue('can_request'),
          'credit_limit' => $this->decimal(10,2)->notNull(),
          'billing_cycle' => $this->integer()->notNull(),
          'next_statement_date' => $this->timestamp()->notNull(),
          'payment_due_date' => $this->timestamp()->notNull(),
          'grace_period' => $this->integer()->notNull()->defaultValue(45),
          'minimal_payment' => $this->decimal(10,2)->notNull()->defaultValue(0),
          'total_payment' => $this->decimal(10,2)->notNull(),
          'meta' => $this->text(),
          'created_at' => $this->timestamp()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
          'updated_at' => $this->timestamp()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%creadit_card}}');
    }
}
