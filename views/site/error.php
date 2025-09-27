<?php

/**
 * @var View $this
 */

use yii\web\View;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('layout', Yii::t('layout', 'Page not found'));

?>

<!-- MAIN START -->
<main class="wo-main overflow-hidden">
    <!-- Appreciation Start -->
    <section class="wo-main-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="wo-404error">
                        <figure class="wo-404error__img">
                            <?= Html::img('/images/404.jpg', ['alt' => Yii::t('layout', '404 page')]); ?>
                        </figure>
                        <div class="wo-errorcontent">
                            <h3><?= Yii::t('content', 'Ooops! Something Went Wrong :('); ?></h3>
                            <p><?= Yii::t('content', 'The page you requested was not found.'); ?></p>
                            <a href="<?= Url::to([Yii::$app->homeUrl]); ?>" class="wo-btn"><?= Yii::t('content', 'Back To Home'); ?></a>
                            <!--<a href="javascript:void(0);" class="wo-reportbtn">Report Issue</a>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Appreciation End -->
</main>
<!-- MAIN END -->