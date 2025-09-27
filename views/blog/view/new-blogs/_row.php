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

<li>
    <figure class="wo-widgetcomments__img">
        <?= Html::img($model->pic, [
            'alt' => $model->title,
        ]); ?>
    </figure>
    <div class="wo-widgetcomments__title">
        <h4><a href="<?= Url::to(['blog/view', 'slug' => $model->slug]); ?>"><?= $model->title ?></a></h4>
    </div>
</li>
