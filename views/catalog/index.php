<?php

/**
 * @var View $this
 * @var ActiveDataProvider $dataProvider
 * @var array $search
 */

use yii\data\ActiveDataProvider;
use yii\web\View;

$this->render('index/meta/_tag', ['search' => $search]);

?>

<!-- BANNER START -->
<div class="wo-innerbanner-wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="wo-innerbanner">
                    <div class="wo-searchbar">
                        <div class="wo-searchbar__title">
                            <h1><?= $this->params['h1'] ?></h1>
                        </div>
                        <?= $this->render('index/_search', ['search' => $search]); ?>
                    </div>
                    <?= $this->render('index/_brands'); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- BANNER END -->

<!-- MAIN START -->
<main class="wo-main overflow-hidden">
    <!-- Search Result START -->
    <section class="wo-main-section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <?= $this->render('index/_models', ['search' => $search]); ?>
                    <?= $this->render('index/_cars', ['dataProvider' => $dataProvider]); ?>
                </div>
            </div>
        </div>
    </section>
    <!-- Search Result END -->
    <?= $this->render('index/_content'); ?>
</main>
<!-- MAIN END -->

