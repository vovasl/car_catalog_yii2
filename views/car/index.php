<?php

/**
 * @var View $this
 * @var Car $model
 */

use \app\models\Car;
use yii\web\View;

$this->render('index/meta/_tag', [
    'model' => $model
]);

?>

<main class="wo-main overflow-hidden">
    <!-- Vehicle Single START -->
    <section class="wo-main-section">
        <div class="container">
            <div class="row">
                <div id="wo-twocolumns" class="wo-twocolumns">
                    <div class="col-lg-8">
                        <?= $this->render('index/_header', ['model' => $model]); ?>
                        <?= $this->render('index/_gallery', ['model' => $model]); ?>
                        <?= $this->render('index/_specifications', ['model' => $model]); ?>
                    </div>
                    <div class="col-lg-4">
                        <?= $this->render('index/_details', ['model' => $model]) ?>
                        <?= $this->render('index/_new'); ?>
                    </div>
                </div>
                <?= $this->render('index/_similar', ['model' => $model]); ?>
            </div>
        </div>
    </section>
    <!-- Vehicle Single END -->
</main>
