<?php

/**
 * @var View $this
 * @var Car $model
 */

use \app\models\Car;
use yii\web\View;

$this->title = Yii::t('car', 'VIN history: {vehicle_vin} price history {vehicle_year} {vehicle_brand} {vehicle_model}', [
    'vehicle_vin' => $model->vehicle_vin,
    'vehicle_brand' => $model->vehicle_brand,
    'vehicle_model' => $model->vehicle_model,
    'vehicle_year' => $model->vehicle_year
]);

$this->registerMetaTag([
    'name' => 'description',
    'content' => Yii::t('car', 'On {vehicle_sale_date}, at an {vehicle_auction} auction, a {vehicle_year} {vehicle_brand} {vehicle_model} with a {vehicle_engine} engine, identified by VIN {vehicle_vin}, was successfully sold. This particular vehicle was listed as lot number {vehicle_lot_id} and had incurred damage to its {vehicle_primary_damage} section. The winning bid for this car reached {vehicle_price},and it had recorded {vehicle_odometer} miles on the odometer during the auction.', [
        'vehicle_brand' => $model->vehicle_brand,
        'vehicle_model' => $model->vehicle_model,
        'vehicle_year' => $model->vehicle_year,
        'vehicle_engine' => $model->vehicle_engine,
        'vehicle_vin' => $model->vehicle_vin,
        'vehicle_auction' => $model->vehicle_auction,
        'vehicle_sale_date' => $model->vehicle_sale_date,
        'vehicle_lot_id' => $model->vehicle_lot_id,
        'vehicle_primary_damage' => $model->vehicle_primary_damage,
        'vehicle_price' => $model->vehicle_price,
        'vehicle_odometer' => $model->vehicle_odometer
    ])
]);

$this->params['h1'] = Yii::t('car', '{vehicle_vin} |{vehicle_year} {vehicle_brand} {vehicle_model} {vehicle_configuration}', [
    'vehicle_year' => $model->vehicle_year,
    'vehicle_brand' => $model->vehicle_brand,
    'vehicle_model' => $model->vehicle_model,
    'vehicle_vin' => $model->vehicle_vin,
    'vehicle_configuration' => $model->vehicle_configuration
]);