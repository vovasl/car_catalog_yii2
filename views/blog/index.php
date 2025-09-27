<?php

/**
 * @var View $this
 * @var ActiveDataProvider $dataProvider
 */

use yii\data\ActiveDataProvider;
use yii\web\View;
use yii\widgets\ListView;

$this->render('index/meta/_tag');

?>

<!-- MAIN START -->
<main class="wo-main overflow-hidden">
    <!-- Appreciation Start -->
    <section class="wo-main-section">
        <div class="container">
            <div class="row justify-content-md-center">
                <div class="wo-forumgrid-wrap">
                    <?= ListView::widget([
                        'dataProvider' => $dataProvider,
                        'options' => ['class' => 'wo-articles-wrap', 'tag' => 'div'],
                        'itemView' => 'index/_row',
                        'itemOptions' => ['class' => 'col-12 col-md-6 col-lg-6 col-xl-4', 'tag' => 'div'],
                        'layout' => "{items}<div class=\"wo-articles-wrap\"><div class=\"col-12\"><nav class=\"wo-pagination\">{pager}</nav></div></div>",

                        'pager' => [
                            'prevPageLabel' => false,
                            'nextPageLabel' => false,
                            'options' => [
                                'tag' => 'ul',
                            ],
                            'activePageCssClass' => 'wo-active'
                        ]
                    ]);?>
                </div>
            </div>
        </div>
    </section>
    <!-- Appreciation End -->
</main>
<!-- MAIN END -->