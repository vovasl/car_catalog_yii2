<?php

/**
 * @var View $this
 * @var Blog $model
 */

use app\models\Blog;
use yii\web\View;


$this->title = Yii::t('content', 'Unveiling Salvage Car Secrets: Copart & IAAI Auctions');

$this->registerMetaTag([
    'name' => 'description',
    'content' => Yii::t('content', 'Discover hidden insights into the world of salvage cars through Copart and IAAI auctions in our revealing blog.')
]);

$this->params['h1'] = Yii::t('content', 'Unveiling Salvage Car Secret');

?>