<?php

/**
 * @var View $this
 */

use yii\web\View;
use app\helpers\CarHelper;

?>

<div class="wo-widget">
    <div class="wo-widget__title">
        <h2><?= Yii::t('car', 'New Vehicles'); ?>:</h2>
    </div>
    <div class="wo-widget__content wo-widgetcomments">
        <?= implode(', ', CarHelper::getNewLinks()); ?>
    </div>
</div>
