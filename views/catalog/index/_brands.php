<?php

/**
 * @var View $this
 */

use app\helpers\CatalogHelper;
use yii\web\View;

?>

<div class="wo-brands">
    <div class="wo-brands__title">
        <h3><?= Yii::t('car', 'Popular Brands'); ?></h3>
    </div>
    <div class="wo-brands__slider owl-carousel">
        <?php foreach (CatalogHelper::popularBrands() as $brand): ?>
            <div class="wo-branditem">
                <a href="<?= CatalogHelper::brandLink($brand->name); ?>">
                    <h4><?= $brand->name; ?></h4>
                    <span><?= $brand->count; ?> <?= Yii::t('car', 'Vehicles'); ?></span>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
