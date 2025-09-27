<?php

/**
 * @var View $this
 * @var Blog $model
 */

use app\models\Blog;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;

?>

<div class="wo-articles">
    <div class="wo-articles__head">
        <div class="wo-articles-title">
            <h3><a href="<?= Url::to(['blog/view', 'slug' => $model->slug]); ?>"><?= $model->title ?></a></h3>
        </div>
    </div>
    <div class="wo-description">
        <p><?= $model->description; ?></p>
    </div>
    <figure class="wo-articles__img">
        <?= Html::img($model->pic, [
            'alt' => $model->title,
        ]); ?>
    </figure>
    <ul class="wo-articlesmeta">
        <li><span><i class="ti-calendar"></i><?= $model->date; ?></span></li>
    </ul>
</div>

