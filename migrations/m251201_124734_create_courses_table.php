<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%courses}}`.
 */
class m251201_124734_create_courses_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
{
    $tableOptions = null;
    if ($this->db->driverName === 'mysql') {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
    }

    $this->createTable('{{%courses}}', [
        'id' => $this->primaryKey(),
        'title' => $this->string(255)->notNull(),
        'description' => $this->text(),
        'price' => $this->decimal(10, 2)->defaultValue(0),
        'category_id' => $this->integer()->notNull(),
        'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
    ], $tableOptions);

    $this->addForeignKey(
        'fk_courses_category_id',
        '{{%courses}}',
        'category_id',
        '{{%categories}}',
        'id',
        'CASCADE',
        'CASCADE'
    );
}

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%courses}}');
    }
}
