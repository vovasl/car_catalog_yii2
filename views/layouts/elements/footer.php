<?php

/**
 * @var View $this
 */

use app\widgets\Menu;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;

?>

<!-- FOOTER START -->
<footer class="wo-footer-wrap">
    <?= Html::img('/images/footer/shape.png', [
        'alt' => Yii::t('layout', 'Alt'),
        'class' => 'wo-footershape'
    ]); ?>
    <div class="wo-footer">
        <div class="container">
            <div class="row">

                <div class="wo-fthree-columns">
                    <div class="col-12 col-lg-6">
                        <strong class="wo-f-logo">
                            <a href="<?= Url::to([Yii::$app->homeUrl]); ?>">
                                <?= Html::img('/images/footer/logo.png', ['alt' => Yii::t('layout', 'Logo')]); ?>
                            </a>
                        </strong>
                        <div class="wo-fdescription">
                            <p><?= Yii::t('layout', 'Gain access to a vast database of photographs from insurance auctions in the USA, such as Copart and IAAI, giving you an in-depth look at vehicles with various degrees of damage'); ?></p>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="wo-footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="wo-footernav-content">
                        <p class="wo-copyrights"><?= Yii::t('layout', 'Copyrights © 2021 by  All Rights Reserved'); ?></p>
                        <nav class="wo-footernav">
                            <?= Menu::widget([
                                'items' => [
                                    ['label' => Yii::t('layout', 'Legal Privacy'), 'url' => ['/site/privacy']],
                                    ['label' => Yii::t('layout', 'Terms & Conditions'), 'url' => ['/site/terms']],
                                    ['label' => Yii::t('layout', 'Contact US'), 'url' => ['/site/contact']],
                                ]
                            ]);
                            ?>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- FOOTER END -->
