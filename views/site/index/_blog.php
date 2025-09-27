<?php

/**
 * @var View $this
 */

use app\models\Blog;
use yii\web\View;

?>

<!-- Vehicles Featured Start -->
<section class="wo-main-section">
    <div class="container">
        <div class="row justify-content-md-center">
            <div class="col-lg-8">
                <div class="wo-sectionhead">
                    <div class="wo-sectionhead__title">
                        <span><?= Yii::t('content', 'Grab World’s Trend With'); ?></span>
                        <h2><?= Yii::t('content', 'Our Latest <em>Articles &amp; Tips</em>'); ?></h2>
                    </div>
                    <div class="wo-sectionhead__description">
                        <p><?= Yii::t('content', 'In our blog, we provide a comprehensive overview of salvaged vehicles with various types of damages available at insurance auctions like Copart and IAAI in the USA. Discover the potential for investment and restoration in this unique niche of the used car market, where opportunities for profit are as valuable as gold.'); ?></p>
                    </div>
                </div>
            </div>
            <div class="wo-articles-wrap">
                <?php foreach (Blog::getHome() as $model): ?>
                    <?= $this->render('blog/_row', ['model' => $model]); ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<!-- Vehicles Featured End -->
