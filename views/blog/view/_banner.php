<?php

/**
 * @var View $this
 * @var Blog $model
 */

use app\models\Blog;
use yii\helpers\Html;
use yii\web\View;

?>

<!-- BANNER START -->
<div class="wo-forumbanner">
    <div class="container-fluid">
        <div class="row">
            <figure class="wo-forumbanner__img">
                <?= Html::img($model->main_pic, [
                    'alt' => $model->title,
                ]); ?>
            </figure>
        </div>
    </div>
</div>
<!-- BANNER END -->
