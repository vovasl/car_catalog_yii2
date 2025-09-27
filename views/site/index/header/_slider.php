<?php

/**
 * @var View $this
 */

use app\helpers\IndexHelper;
use yii\web\View;

?>

<div id="wo-banner__silder" class="wo-banner__silder owl-carousel">
    <?php foreach (IndexHelper::slider() as $model): ?>
        <?= $this->render('slider/_row', ['model' => $model]); ?>
    <?php endforeach; ?>
</div>