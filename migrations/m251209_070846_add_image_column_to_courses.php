<?php

use yii\db\Migration;

class m251209_070846_add_image_column_to_courses extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
{
    $this->addColumn('{{%courses}}', 'image', $this->string(255)->null()->comment('Путь к изображению'));
}

    public function safeDown()
    {
        $this->dropColumn('{{%courses}}', 'image');
    }
    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251209_070846_add_image_column_to_courses cannot be reverted.\n";

        return false;
    }
    */
}
