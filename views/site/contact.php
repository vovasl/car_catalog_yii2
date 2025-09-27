<?php

/**
 * @var View $this
 * @var ContactForm $model
 */

use app\models\ContactForm;
use yii\web\View;

$this->render('contact/meta/_tag');

?>

<!-- MAIN START -->
<main class="wo-main overflow-hidden">
    <!-- Appreciation Start -->
    <section class="wo-main-section">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-7">
                    <div class="wo-contactformwrap">
                        <div class="wo-replywrap">
                            <?= $this->render('contact/_form', ['model' => $model]); ?>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-5">
                    <?= $this->render('contact/_address'); ?>
                </div>
            </div>
        </div>
    </section>
    <!-- Appreciation End -->
</main>
<!-- MAIN END -->