<?php

use yii\db\Migration;

class m250213_100003_create_subscriptions_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%subscriptions}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'phone' => $this->string(20)->notNull()->comment('Телефон для SMS'),
            'created_at' => $this->integer()->notNull(),
        ]);
        $this->addForeignKey('fk-subscriptions-author', '{{%subscriptions}}', 'author_id', '{{%authors}}', 'id', 'CASCADE', 'CASCADE');
        $this->createIndex('idx-subscriptions-author', '{{%subscriptions}}', 'author_id');
    }

    public function safeDown()
    {
        $this->dropTable('{{%subscriptions}}');
    }
}
