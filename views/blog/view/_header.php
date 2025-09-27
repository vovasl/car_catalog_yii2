<?php

/**
 * @var View $this
 * @var Blog $model
 */

use app\models\Blog;
use yii\web\View;

?>

<div class="col-12">
    <div class="wo-fsingleheader">
        <div class="wo-fsingleheader__title">
            <h1><?= $this->params['h1']; ?></h1>
        </div>
    </div>
    <div class="wo-postmeta-wrap">
        <div class="wo-singlepostmeta">
            <ul class="wo-postmetastatus">
                <li><span><i class="ti-calendar"></i><?= $model->date; ?></span></li>
            </ul>
        </div>
    </div>
</div>
