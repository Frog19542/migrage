<?php

use yii\db\Migration;

class m251204_065503_add_hours_to_course extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
            $this->addColumn('{{%course}}', 'hourse', $this->string()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%course}}', 'hourse');
    }

}
