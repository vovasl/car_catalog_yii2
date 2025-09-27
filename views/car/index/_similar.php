<?php

/**
 * @var View $this
 * @var Car $model
 */

use yii\web\View;
use app\models\Car;

?>

<div class="col-12">
    <div class="wo-singlelikepost">
        <div class="wo-singlelikepost__title">
            <h3><?= Yii::t('car', 'Similar Vehicles'); ?></h3>
        </div>
        <div class="wo-singlelikepost__content">
            <div class="row">
                <?php foreach ($model->similar as $item): ?>
                    <div class="col-md-6 col-xl-4">
                        <?= $this->render('../../catalog/index/_row', ['model' => $item]); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
