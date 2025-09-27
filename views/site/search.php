<?php

/**
 * @var View $this
 * @var Car $model
 * @var string $vin
 */

use app\models\Car;
use yii\web\View;

$this->render('search/meta/_tag', [
    'vin' => $vin
]);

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
                        <?= $this->render('search/_search', ['vin' => $vin]); ?>
                    </div>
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
                    <?= $this->render('search/_result', ['model' => $model]); ?>
                </div>
            </div>
        </div>
    </section>
    <!-- Search Result END -->
</main>
<!-- MAIN END -->