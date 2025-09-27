<?php

/**
 * @var View $this
 */

use app\helpers\CatalogHelper;
use app\helpers\IndexHelper;
use yii\web\View;

?>

<!-- Spare Parts Start -->
<section class="wo-main-section wo-bodytype-wrap">
    <div class="wo-bodytype-section">
        <span class="wo-bodytype-section__bg"></span>
        <div class="container">
            <div class="row justify-content-md-center">
                <div class="col-lg-8">
                    <div class="wo-sectionhead">
                        <div class="wo-sectionhead__title">
                            <span><?= Yii::t('car', 'Make a Quick Search'); ?></span>
                            <h2><?= Yii::t('car', 'Top <em>Car Brand</em>'); ?></h2>
                        </div>
                        <div class="wo-sectionhead__description">
                            <p><?= Yii::t('content', 'Get acquainted with car brands from US auctions that offer reliability and affordability'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <ul class="wo-bodytype">
                    <?php foreach (IndexHelper::topBrands() as $brand): ?>
                        <li>
                            <img src="/images/index/vehicles-body/<?= $brand['icon']; ?>" alt="<?= $brand['name']; ?>">
                            <h3><?= $brand['name']; ?></h3>
                            <a href="<?= CatalogHelper::brandLink($brand['name']); ?>"><?= Yii::t('content', 'View All'); ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>
<!-- Spare Parts END -->
