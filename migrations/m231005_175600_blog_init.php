<?php

use yii\db\Migration;

/**
 * Class m231005_175600_blog_init
 */
class m231005_175600_blog_init extends Migration
{

    /**
     * @return void
     */
    public function up()
    {
        $this->createTable('{{%blog}}', [
            'id' => $this->primaryKey(),
            'created_at' => $this->timestamp(),
            'title_en' => $this->string()->notNull(),
            'title_es' => $this->string()->notNull(),
            'slug' => $this->string()->unique()->notNull(),
            'main_pic' => $this->string(),
            'pic' => $this->string(),
            'content_en' => $this->text()->notNull(),
            'content_es' => $this->text()->notNull(),
            'home' => $this->smallInteger()->defaultValue(0)
        ]);

        $this->createIndex('idx-blog-top', '{{%blog}}', 'home');

        $this->insert('{{%blog}}', [
            'title_en' => '[EN]: Top 10 Tips To Build Your Professional Team To Face Any Situation At Any Time With Confidence',
            'title_es' => '[ES]: Top 10 Tips To Build Your Professional Team To Face Any Situation At Any Time With Confidence',
            'slug' => 'top-10-tips-to-build-your-professional-team-to-face-any-situation-at-any-time-with-confidence',
            'main_pic' => '/images/inner-banner/img-02.jpg',
            'pic' => '/images/index/articles/img-01.jpg',
            'content_en' => '<h3>The Introduction</h3><p>Consectetur adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua enimtions an admistemi minim veniam. Quis nostrud exercitation ullamco laboris nisi ut aliquip extatioea commo consequat
                                            aute irure dolor inhenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt intaki culpa qui officia perspiciatis unde.</p>
                                        <p>Domnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem
                                            quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos quistan miki ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur,
                                            adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem.</p>',
            'content_es' => '<h3>[ES]: The Introduction</h3><p>Consectetur adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua enimtions an admistemi minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip extatioea commo consequat
                                            aute irure dolor inhenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt intaki culpa qui officia perspiciatis unde.</p>
                                        <p>Domnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem
                                            quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos quistan miki ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur,
                                            adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem.</p>',
            'home' => 1
        ]);

        $this->insert('{{%blog}}', [
            'title_en' => '[EN]: Is it Safe to Buy Imported Car Leaving Local Cars Behind',
            'title_es' => '[ES]: Is it Safe to Buy Imported Car Leaving Local Cars Behind',
            'slug' => 'is-it-safe-to-buy-imported-car-leaving-local-cars-behind',
            'main_pic' => '/images/inner-banner/img-02.jpg',
            'pic' => '/images/index/articles/img-03.jpg',
            'content_en' => '<p>Domnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem
                                            quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos quistan miki ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur,
                                            adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem.</p>',
            'content_es' => '<p>[ES]: Domnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem
                                            quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos quistan miki ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur,
                                            adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem.</p>',
            'home' => 1
        ]);

        $this->insert('{{%blog}}', [
            'title_en' => '[EN]: Tesla Model S: Top Secret Car Collector’s Garage',
            'title_es' => '[ES]: Tesla Model S: Top Secret Car Collector’s Garage',
            'slug' => 'tesla-model-s-top-secret-car-collectors-garage',
            'main_pic' => '/images/inner-banner/img-01.jpg',
            'pic' => '/images/index/articles/img-02.jpg',
            'content_en' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas vehicula sapien nec nisi aliquam, vitae finibus purus sodales. Mauris at turpis nulla. Curabitur nec tellus est. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Vestibulum pharetra arcu ac arcu varius, non congue neque aliquet. Pellentesque at feugiat purus. Aenean faucibus vehicula eros.</p>',
            'content_es' => '<p>[ES]: Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas vehicula sapien nec nisi aliquam, vitae finibus purus sodales. Mauris at turpis nulla. Curabitur nec tellus est. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Vestibulum pharetra arcu ac arcu varius, non congue neque aliquet. Pellentesque at feugiat purus. Aenean faucibus vehicula eros.</p>',
            'home' => 0
        ]);

    }

    /**
     * @return void
     */
    public function down()
    {
        $this->dropTable('{{%blog}}');
    }
}
