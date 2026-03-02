<?php

use yii\base\InvalidConfigException;
use yii\db\Migration;
use yii\rbac\DbManager;

/**
 * Инициализация RBAC (таблицы + роль user и право manageCatalog).
 */
class m250213_100004_rbac_init_and_catalog extends Migration
{
    protected function getAuthManager()
    {
        $authManager = Yii::$app->getAuthManager();
        if (!$authManager instanceof DbManager) {
            throw new InvalidConfigException('Configure "authManager" (DbManager) in config.');
        }
        return $authManager;
    }

    public function safeUp()
    {
        $authManager = $this->getAuthManager();
        $this->db = $authManager->db;

        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        if ($this->db->getTableSchema($authManager->ruleTable, true) === null) {
            $this->createTable($authManager->ruleTable, [
                'name' => $this->string(64)->notNull(),
                'data' => $this->binary(),
                'created_at' => $this->integer(),
                'updated_at' => $this->integer(),
                'PRIMARY KEY ([[name]])',
            ], $tableOptions);

            $this->createTable($authManager->itemTable, [
                'name' => $this->string(64)->notNull(),
                'type' => $this->smallInteger()->notNull(),
                'description' => $this->text(),
                'rule_name' => $this->string(64),
                'data' => $this->binary(),
                'created_at' => $this->integer(),
                'updated_at' => $this->integer(),
                'PRIMARY KEY ([[name]])',
                'FOREIGN KEY ([[rule_name]]) REFERENCES ' . $authManager->ruleTable . ' ([[name]]) ON DELETE SET NULL ON UPDATE CASCADE',
            ], $tableOptions);
            $this->createIndex('idx-auth_item-type', $authManager->itemTable, 'type');

            $this->createTable($authManager->itemChildTable, [
                'parent' => $this->string(64)->notNull(),
                'child' => $this->string(64)->notNull(),
                'PRIMARY KEY ([[parent]], [[child]])',
                'FOREIGN KEY ([[parent]]) REFERENCES ' . $authManager->itemTable . ' ([[name]]) ON DELETE CASCADE ON UPDATE CASCADE',
                'FOREIGN KEY ([[child]]) REFERENCES ' . $authManager->itemTable . ' ([[name]]) ON DELETE CASCADE ON UPDATE CASCADE',
            ], $tableOptions);

            $this->createTable($authManager->assignmentTable, [
                'item_name' => $this->string(64)->notNull(),
                'user_id' => $this->string(64)->notNull(),
                'created_at' => $this->integer(),
                'PRIMARY KEY ([[item_name]], [[user_id]])',
                'FOREIGN KEY ([[item_name]]) REFERENCES ' . $authManager->itemTable . ' ([[name]]) ON DELETE CASCADE ON UPDATE CASCADE',
            ], $tableOptions);
        }

        if (!$authManager->getPermission('manageCatalog')) {
            $perm = $authManager->createPermission('manageCatalog');
            $perm->description = 'CRUD книг и авторов';
            $authManager->add($perm);
        }
        if (!$authManager->getRole('user')) {
            $role = $authManager->createRole('user');
            $role->description = 'Авторизованный пользователь (CRUD каталога)';
            $authManager->add($role);
            $authManager->addChild($authManager->getRole('user'), $authManager->getPermission('manageCatalog'));
        }
        // Назначить роль user всем существующим пользователям
        $role = $authManager->getRole('user');
        if ($role) {
            $userIds = (new \yii\db\Query())->select('id')->from('{{%user}}')->column();
            foreach ($userIds as $userId) {
                if (!$authManager->getAssignment('user', $userId)) {
                    $authManager->assign($role, $userId);
                }
            }
        }
    }

    public function safeDown()
    {
        $authManager = $this->getAuthManager();
        $this->db = $authManager->db;

        if ($authManager->getRole('user')) {
            $authManager->remove($authManager->getRole('user'));
        }
        if ($authManager->getPermission('manageCatalog')) {
            $authManager->remove($authManager->getPermission('manageCatalog'));
        }

        $this->dropTable($authManager->assignmentTable);
        $this->dropTable($authManager->itemChildTable);
        $this->dropTable($authManager->itemTable);
        $this->dropTable($authManager->ruleTable);
    }
}
