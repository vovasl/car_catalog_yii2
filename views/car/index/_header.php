<?php

/**
 * @var View $this
 * @var Car $model
 */

use \app\models\Car;
use yii\web\View;

?>

<div class="wo-vsinglehead">
    <div class="wo-vsinglehead__title">
        <address><i class="ti-location-pin"></i><?= $model->vehicle_location; ?></a></address>
        <h1><?= $this->params['h1'] ?></h1>
    </div>
    <ul class="wo-vsinglehead__share">
        <li>
            <span><i class="ti-eye"></i><?= $model->vehicle_auction; ?></span>
        </li>
        <li>
            <span><i class="ti-bookmark-alt"></i><?= Yii::t('car', 'Lot id:'); ?> <?= $model->vehicle_lot_id; ?></span>
        </li>
    </ul>
</div>
