<?php

/**
 * @var View $this
 * @var Car $model
 */

use app\helpers\CarHelper;
use app\models\Car;
use yii\web\View;

?>

<aside id="wo-sidebar" class="wo-sidebar">
    <div class="wo-sidebarprice">
        <div class="wo-sidebarprice__title">
            <h3><?= Yii::t('car', 'Price'); ?></h3>
        </div>
        <div class="wo-sidebarprice__content">
            <div class="wo-priceinfo">
                <div class="wo-priceinfo__final">
                    <strong><sup>$</sup><?= $model->vehicle_price; ?></strong>
                </div>
            </div>
            <div class="wo-dealerinfo">
                <ul>
                    <?php foreach (CarHelper::details() as $item): ?>
                        <?php $val = $model->{$item['value']}; ?>
                        <?php if(CarHelper::notEmpty($val)): ?>
                            <li>
                                <strong><?= $item['name'] ?>:</strong>
                                <?= $val ?>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</aside>
