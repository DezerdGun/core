<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%users_applications}}`.
 */
class m250123_121843_create_users_applications_table extends Migration
{
  /**
   * {@inheritdoc}
   */
  public function safeUp()
  {
    $this->createTable('{{%users_applications}}', [
      'id' => $this->primaryKey(),
      'type' => $this->string(20),
      'text' => $this->text(),
      'state' => $this->string(20),
      'user_id' => $this->decimal(38, 0),
      'customer' => $this->string(10),
      'branch' => $this->string(6),
      'operator_login' => $this->string(40),
      'branch_id' => $this->decimal(38, 0),
      'abs_app_id' => $this->string(20),
      'create_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
      'accept_at' => $this->timestamp(),
      'update_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
      'custom_design' => $this->integer()->defaultValue(0),
      'product_id' => $this->string(20),
      'target_mfo' => $this->string(45),
    ]);
  }

  /**
   * {@inheritdoc}
   */
  public function safeDown()
  {
    $this->dropTable('{{%users_applications}}');
  }
}
