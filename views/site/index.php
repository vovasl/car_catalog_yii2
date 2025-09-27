<?php

/**
 * @var View $this
 */

use yii\web\View;

$this->render('index/meta/_tag');

?>

<?= $this->render('index/_header'); ?>

<!-- MAIN START -->
<main class="wo-main overflow-hidden">

    <?= $this->render('index/_new_cars'); ?>

    <?= $this->render('index/_brands'); ?>

    <?= $this->render('index/_blog'); ?>

</main>
<!-- MAIN END -->
