<?php

use yii\db\Migration;

/**
 * Class m241011_054437_add_white_list_column_to_fraud_controls
 */
class m241011_054437_add_white_list_column_to_fraud_controls extends Migration
{
    /**
     * {@inheritdoc}
     */
  public function safeUp()
  {
    $this->addColumn('{{%fraud_controls}}', 'white_list', $this->text()->null());
  }

    /**
     * {@inheritdoc}
     */
  public function safeDown()
  {
    $this->dropColumn('{{%fraud_controls}}', 'white_list');
  }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241011_054437_add_white_list_column_to_fraud_controls cannot be reverted.\n";

        return false;
    }
    */
}
