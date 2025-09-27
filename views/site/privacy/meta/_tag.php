<?php

/**
 * @var View $this
 */

use yii\web\View;

$this->title = Yii::t('content', 'Privacy Policy');

$this->registerMetaTag([
    'name' => 'description',
    'content' => Yii::t('content', 'Privacy Policy')
]);

$this->params['h1'] = Yii::t('content', 'Privacy Policy');

?>