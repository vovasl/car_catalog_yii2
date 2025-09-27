<?php

/**
 * @var View $this
 * @var Car $model
 */

use app\helpers\CarHelper;
use \app\models\Car;
use yii\helpers\Html;
use yii\web\View;

?>

<ul class="wo-vslider-features">
    <?php foreach (CarHelper::mainSpecifications() as $item): ?>
        <?php $val = $model->{$item['value']}; ?>
        <?php if(CarHelper::notEmpty($val)): ?>
            <li>
                <?= Html::img('/images/vehicle-single/features/' . $item['icon'], [
                    'alt' => $item['name']
                ]); ?>
                <span><?= $item['name']; ?></span>
                <h4><?= $val; ?></h4>
            </li>
        <?php endif; ?>
    <?php endforeach; ?>
</ul>

<div class="wo-vsingledetails">
    <div class="wo-vsingledetails__title">
        <h3><?= Yii::t('car', 'Vehicle Main Features'); ?></h3>
    </div>
    <div class="wo-vsingledetails__content">
        <div class="wo-description">
            <p>
                <?= Yii::t('car', 'You can review the price history, photos of the {vehicle_year} {vehicle_brand} {vehicle_model}, with VIN number VIN {vehicle_vin}, sold in {vehicle_sale_date} with a mileage of {vehicle_odometer} miles.', [
                    'vehicle_year' => $model->vehicle_year,
                    'vehicle_brand' => $model->vehicle_brand,
                    'vehicle_model' => $model->vehicle_model,
                    'vehicle_vin' => $model->vehicle_vin,
                    'vehicle_sale_date' => $model->vehicle_sale_date,
                    'vehicle_odometer' => $model->vehicle_odometer
                ]); ?>
            </p>
        </div>
        <div class="wo-featureslist">
            <ul>
                <?php foreach (CarHelper::specifications() as $item): ?>
                    <?php $val = $model->{$item['value']}; ?>
                    <?php if(CarHelper::notEmpty($val)): ?>
                        <li>
                            <div class="wo-featureslistcontent">
                                <strong>
                                    <?= Html::img('/images/vehicle-single/features/icon/' . $item['icon'], [
                                        'alt' => $item['name']
                                    ]); ?>
                                    <?= $item['name']; ?> :
                                </strong>
                                <span><?= $val; ?></span>
                            </div>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>