<?php

/**
 * @var View $this
 * @var Car $model
 */

use app\helpers\CarHelper;
use app\helpers\CatalogHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;
use app\models\Car;

?>

<div class="wo-topvehicles">
    <div class="wo-username">
        <?= Yii::t('car', 'Auction'); ?>: <?= $model->vehicle_auction ?>
    </div>
    <div class="wo-vehiclesslider">
        <div class="wo-vehiclesimgslider  owl-carousel">
            <?php foreach ($model->catalogImages as $k => $image): ?>
                <div class="item">
                    <figure class="wo-vehicles-img">
                        <picture>
                            <source srcset="<?= $model->getImagePath($k); ?>" type="image/jpeg">
                            <?= Html::img($model->getImagePath($k), [
                                'alt' => Yii::t('car', '{number} Photograph of a damaged car {vin} {mark} {model} {year}', [
                                        'number' => $k + 1,
                                        'vin' => $model->vehicle_vin,
                                        'mark' => $model->vehicle_brand,
                                        'model' => $model->vehicle_model,
                                        'year' => $model->vehicle_year,
                                ]),
                                'fetchpriority' => "high",
                                'loading' => "lazy",
                            ]); ?>
                        </picture>
                    </figure>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="wo-vehiclesimg-tags">
            <div class="wo-tags">
                <a href="<?= CatalogHelper::yearLink($model->vehicle_brand, $model->vehicle_model, $model->vehicle_year); ?>" class="wo-tag-sale"><?= $model->vehicle_year; ?></a>
                <a href="<?= CatalogHelper::brandLink($model->vehicle_brand); ?>" class="wo-tag-featured"><?= $model->vehicle_brand; ?></a>
                <a href="<?= CatalogHelper::modelLink($model->vehicle_brand, $model->vehicle_model); ?>" class="wo-tag-rent"><?= $model->vehicle_model; ?></a>
            </div>

        </div>
    </div>
    <div class="wo-vehicles">

        <div class="wo-vehicles__title">
            <h5><a href="<?= CarHelper::link($model); ?>"><?= $model->catalogName; ?></a><span><sup>$</sup><?= $model->vehicle_price; ?><sup></h5>
        </div>
        <ul class="wo-vehicles__list">
            <?php foreach (CarHelper::catalogSpecifications() as $item): ?>
                <?php $val = $model->{$item['value']}; ?>
                <?php if(CarHelper::notEmpty($val)): ?>
                    <li>
                        <span>
                            <i class="wo-themeicon"><?= Html::img('/images/theme-icon/' . $item['icon']); ?></i>
                            <?= $val ?>
                        </span>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="wo-postmeta">
        <address><i class="ti-location-pin"></i> <?= $model->vehicle_location; ?></address>
    </div>
</div>