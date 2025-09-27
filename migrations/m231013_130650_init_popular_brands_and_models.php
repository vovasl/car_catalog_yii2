<?php

use yii\db\Migration;

/**
 * Class m231013_130650_init_popular_brands_and_models
 */
class m231013_130650_init_popular_brands_and_models extends Migration
{

    public function up()
    {
        $this->createTable('{{%popular_brands}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'count' => $this->integer()->defaultValue(0)
        ]);

        $this->createIndex('idx-popular-brands-name', '{{%popular_brands}}', 'name');

        $this->createTable('{{%popular_models}}', [
            'id' => $this->primaryKey(),
            'brand' => $this->string()->notNull(),
            'model' => $this->string()->notNull(),
            'count' => $this->integer()->defaultValue(0)
        ]);
        $this->createIndex('idx-popular-models-brand', '{{%popular_models}}', 'brand');
        $this->createIndex('idx-popular-models-model', '{{%popular_models}}', 'model');
    }

    public function down()
    {
        $this->dropTable('{{%popular_brands}}');
        $this->dropTable('{{%popular_models}}');
    }
}
