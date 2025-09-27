<?php

/**
 * @var View $this
 */

use yii\web\View;

$this->title = Yii::t('content', 'Contact Us');

$this->registerMetaTag([
    'name' => 'description',
    'content' => Yii::t('content', 'Contact Us')
]);

$this->params['h1'] = Yii::t('content', 'Contact Us');

?>