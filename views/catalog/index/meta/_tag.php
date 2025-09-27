<?php

/**
 * @var View $this
 * @var array $search
 */

use yii\web\View;

if(!empty($search['brand'])) {

    $values = [
        'vehicle_brand' => (!empty($search['brand'])) ? ucfirst($search['brand']) : '',
        'vehicle_model' => (!empty($search['carModel'])) ? ' '. ucfirst($search['carModel']) : '',
        'vehicle_year' => (!empty($search['year'])) ? ' '. $search['year'] : '',
    ];

    $title = Yii::t('car', 'Copart and IAAI Price History {vehicle_year} {vehicle_brand} {vehicle_model}', $values);
    $description = Yii::t('car', 'Discover the Copart and IAAI price history for the {vehicle_year} {vehicle_brand} {vehicle_model}', $values);
    $h1 = Yii::t('car', 'Price History {vehicle_year} {vehicle_brand} {vehicle_model} ', $values);
}
else {
    $title = Yii::t('car', 'Comprehensive Catalog of US Salvage Cars - Copart and IAAI Price History');
    $description = Yii::t('car', 'Explore our extensive catalog of US salvage cars, complete with Copart and IAAI price history data for informed buying decisions');
    $h1 = Yii::t('car', 'Salvage Car Catalog');
}

$this->title = $title;
$this->registerMetaTag([
    'name' => 'description',
    'content' => $description
]);
$this->params['h1'] = $h1;

?>