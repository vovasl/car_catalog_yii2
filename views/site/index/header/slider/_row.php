<?php

/**
 * @var View $this
 * @var Car $model
 */

use app\helpers\CarHelper;
use app\helpers\CatalogHelper;
use app\models\Car;
use yii\helpers\Html;
use yii\web\View;

?>

<figure>
    <?= Html::img($model->mainImage, [
        'alt' => "{$model->catalogName}",
    ]); ?>
    <figcaption class="wo-slidercontent">
        <div class="wo-slidercontent__title">
            <div class="wo-tags">
                <a href="<?= CatalogHelper::yearLink($model->vehicle_brand, $model->vehicle_model, $model->vehicle_year); ?>" class="wo-tag-sale"><?= $model->vehicle_year; ?></a>
                <a href="<?= CatalogHelper::brandLink($model->vehicle_brand); ?>" class="wo-tag-featured"><?= $model->vehicle_brand; ?></a>
                <a href="<?= CatalogHelper::modelLink($model->vehicle_brand, $model->vehicle_model); ?>" class="wo-tag-rent"><?= $model->vehicle_model; ?></a>
            </div>
            <h2><a href="<?= CarHelper::link($model); ?>"><?= $model->vehicle_vin; ?></a><span><sup><?= Yii::t('car', 'Price'); ?> $</sup><?= $model->vehicle_price; ?></span></h2>
        </div>
        <ul class="wo-slidercontent__featured">
            <?php foreach (CarHelper::indexSliderSpecifications() as $item): ?>
                <?php $val = $model->{$item['value']}; ?>
                <?php if(CarHelper::notEmpty($val)): ?>
                    <li>
                        <?= Html::img('/images/index/featured/' . $item['icon'], [
                            'alt' => $item['name']
                        ]); ?>
                        <h4><?= $val; ?></h4>
                        <span><?= $item['name']; ?></span>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </figcaption>
</figure>
