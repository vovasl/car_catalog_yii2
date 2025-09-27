<?php

/**
 * @var View $this
 * @var Blog $model
 */

use app\models\Blog;
use yii\web\View;

?>

<div class="wo-widget">
    <div class="wo-widget__title">
        <h2><?= Yii::t('content', 'New posts'); ?>:</h2>
    </div>
    <div class="wo-widget__content wo-widgetcomments">
        <ul>
            <?php foreach (Blog::getNew($model->id) as $blog): ?>
                <?= $this->render('new-blogs/_row', ['model' => $blog]); ?>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
