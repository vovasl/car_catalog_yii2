<?php

/**
 * @var View $this
 * @var Blog $model
 */

use app\models\Blog;
use yii\web\View;

?>

<div class="col-12 col-md-6 col-lg-6 col-xl-4">
    <?= $this->render('../../../blog/index/_row', ['model' => $model]); ?>
</div>
