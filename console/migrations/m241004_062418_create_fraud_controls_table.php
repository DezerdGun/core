<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%fraud_controls}}`.
 */
class m241004_062418_create_fraud_controls_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
      $this->createTable('fraud_controls', [
        'id' => $this->primaryKey(),
        'route' => $this->string(255)->notNull(),
        'session_availability' => $this->boolean()->notNull(), // Use boolean instead of TINYINT
        'score' => $this->float()->notNull(),
        'alerts' => $this->text(), // Use text for CLOB equivalent
        'status' => $this->string(50)->notNull(),
        'stop_message' => $this->string(255),
        'stop_code' => $this->integer(),
        'created_at' => $this->timestamp()->defaultValue(new \yii\db\Expression('CURRENT_TIMESTAMP')),
        'updated_at' => $this->timestamp()->defaultValue(new \yii\db\Expression('CURRENT_TIMESTAMP')),
      ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%fraud_controls}}');
    }
}
