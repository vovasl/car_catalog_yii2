<?php

/**
 * @var View $this
 */

use app\helpers\CatalogHelper;
use yii\helpers\Url;
use yii\web\View;

?>

<!-- CATEGORY START -->
<section class="wo-main-section">
    <div class="container">
        <div class="row justify-content-md-center">
            <div class="col-lg-8">
                <div class="wo-sectionhead">
                    <div class="wo-sectionhead__title">
                        <span><?= Yii::t('content', 'Expand Your Experience With'); ?></span>
                        <h2><?= Yii::t('car', 'Top <em>New Vehicles</em>'); ?></h2>
                    </div>
                    <div class="wo-sectionhead__description">
                        <p><?= Yii::t('content', 'Explore our comprehensive catalog of vehicles sourced from US auctions, and discover the best options for your business'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="wo-topvehicles-wrap">
            <?php foreach (CatalogHelper::newCars() as $item): ?>
                <div class="wo-topvehiclesholder">
                    <?= $this->render('../../catalog/index/_row', ['model' => $item]); ?>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="wo-sectionbtns">
                    <a href="<?= Url::to(['catalog/index']); ?>" class="wo-btn"><?= Yii::t('content', 'Browse All'); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- CATEGORY END -->
