<?php

use yii\db\Migration;

class m251201_124749_add_categories_data extends Migration
{
    public function safeUp()
    {
        $this->insert('{{%categories}}', [
            'name' => 'Программирование',
            'description' => 'Курсы по программированию',
        ]);
        
        $this->insert('{{%categories}}', [
            'name' => 'Дизайн',
            'description' => 'Курсы по дизайну',
        ]);
        
        $this->insert('{{%categories}}', [
            'name' => 'Маркетинг', 
            'description' => 'Курсы по маркетингу',
        ]);
    }

    public function safeDown()
    {
        $this->delete('{{%categories}}', ['id' => [1, 2, 3]]);
    }
}