<?php

/**
 * @var View $this
 */

use yii\web\View;
use app\helpers\CarHelper;

?>

<aside id="wo-sidebar" class="wo-sidebar">
    <div class="wo-sidebarprice">
        <div class="">
            <h3><?= Yii::t('car', 'New Vehicles'); ?></h3>
        </div>
        <div class="wo-sidebarprice__content">
            <div class="wo-dealerinfo">
                <?= implode(', ', CarHelper::getNewLinks()); ?>
            </div>
        </div>
    </div>
</aside>
