<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%rate_limiter}}`.
 */
class m241022_071205_create_rate_limiter_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
      $this->createTable('rate_limiter', [
        'ID' => $this->primaryKey(),
        'CLASS' => $this->string()->notNull(),
        'METHOD' => $this->string()->notNull(),
        'TOTAL_REQUESTS' => $this->integer()->defaultValue(null),
        'MAX_REQUEST' => $this->integer()->notNull(),
        'EXPIRE_TTL' => $this->integer()->notNull(),
        'CREATED_AT' => $this->timestamp()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        'UPDATED_AT' => $this->timestamp()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        'DELETED_AT' => $this->timestamp()->defaultValue(null),
      ]);

      // Insert initial data into RATE_LIMITER
      $this->insert('rate_limiter', [
        'ID' => 5,
        'CLASS' => 'OTP',
        'METHOD' => 'card_check',
        'TOTAL_REQUESTS' => null,
        'MAX_REQUEST' => 1,
        'EXPIRE_TTL' => 5,
        'CREATED_AT' => '2024-08-06 16:38:41',
        'UPDATED_AT' => '2024-08-06 16:38:41',
        'DELETED_AT' => null,
      ]);

      $this->insert('rate_limiter', [
        'ID' => 6,
        'CLASS' => 'API',
        'METHOD' => 'get_main_card_by_phone',
        'TOTAL_REQUESTS' => null,
        'MAX_REQUEST' => 10,
        'EXPIRE_TTL' => 60,
        'CREATED_AT' => '2024-08-06 16:38:53',
        'UPDATED_AT' => '2024-08-06 16:38:53',
        'DELETED_AT' => null,
      ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%rate_limiter}}');
    }
}
