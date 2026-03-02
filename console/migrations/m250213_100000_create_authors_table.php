<?php

use yii\db\Migration;

class m250213_100000_create_authors_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%authors}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull()->comment('ФИО'),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%authors}}');
    }
}
