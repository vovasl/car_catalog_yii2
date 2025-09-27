<?php

/**
 * @var View $this
 */

use yii\helpers\Html;
use yii\web\View;

?>

<div class="wo-ouravailability">
    <div class="wo-ouravailability__title">
        <h3><?= Yii::t('content', 'Our Availability Details'); ?></h3>
    </div>
    <ul class="wo-ouravailability__info">
        <li>
            <figure class="wo-contactimg">
                <?= Html::img('/images/contact/img-02.jpg', [
                    'alt' => Yii::t('content', 'Place Where We Located'),
                ]); ?>
            </figure>
            <div class="wo-contactinfo">
                <span><?= Yii::t('content', 'Place Where We Located'); ?></span>
                <address><?= Yii::$app->params['address']; ?></address>
            </div>
        </li>
        <li>
            <figure class="wo-contactimg">
                <?= Html::img('/images/contact/img-03.jpg', [
                    'alt' => Yii::t('content', 'Email Us If Its Easy For You'),
                ]); ?>
            </figure>
            <div class="wo-contactinfo">
                <span><?= Yii::t('content', 'Email Us If Its Easy For You'); ?></span>
                <h4><a href="mailto:<?= Yii::$app->params['contactEmail']; ?>"><?= Yii::$app->params['contactEmail']; ?></a></h4>
            </div>
        </li>
    </ul>
</div>
