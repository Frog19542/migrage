<?php

use yii\db\Migration;

class m251209_063520_add_to_coutse_column_image extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%courses}}', 'image', $this->string(255)->null()->after('description'));
    }

    /**
     * {@inheritdoc}
     */
    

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
        echo "m251209_063520_add_to_coutse_column_image cannot be reverted.\n";

        return false;
    }
    */
}
