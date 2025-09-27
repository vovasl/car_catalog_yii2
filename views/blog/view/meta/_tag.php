<?php

/**
 * @var View $this
 * @var Blog $model
 */

use app\models\Blog;
use yii\web\View;


$this->title = $model->title;

$this->registerMetaTag([
    'name' => 'description',
    'content' => $model->description
]);

$this->params['h1'] = $model->title;

?>