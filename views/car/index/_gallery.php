<?php

/**
 * @var View $this
 * @var Car $model
 */

use \app\models\Car;
use yii\helpers\Html;
use yii\web\View;

?>

<div id="wo-vsingleslider" class="wo-vsingleslider owl-carousel">
    <?php foreach ($model->images as $k => $image): ?>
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
    <?php endforeach; ?>
</div>
