<?php

/**
 * @var View $this
 * @var Blog $model
 */

use app\models\Blog;
use yii\web\View;

$this->render('view/meta/_tag', ['model' => $model]);

?>

<?= $this->render('view/_banner', ['model' => $model]); ?>

<!-- MAIN START -->
<main class="wo-main">
    <!-- Forum Single Start -->
    <section class="wo-main-section wo-fsingle-section">
        <div class="container">
            <div class="row">
                <?= $this->render('view/_header', ['model' => $model]); ?>
                <div id="wo-twocolumns" class="wo-twocolumns">
                    <div class="col-12 col-md-5 col-xl-4">
                        <aside id="wo-sidebar" class="wo-sidebar">
                            <?= $this->render('view/_new_blogs', ['model' => $model]); ?>
                            <?= $this->render('view/_new_cars'); ?>
                        </aside>
                    </div>
                    <div class="col-12 col-md-7 col-xl-8">
                        <div class="wo-forumsingle-section">
                            <div class="wo-forumcontent">
                                <div class="wo-forumcontent__description">
                                    <?= $model->content; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Forum Single End -->
</main>
<!-- MAIN END -->

