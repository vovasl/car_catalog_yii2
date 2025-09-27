<?php

/**
 * @var View $this
 */

use yii\web\View;

$this->title = Yii::t('content', 'Terms & Conditions');

$this->registerMetaTag([
    'name' => 'description',
    'content' => Yii::t('content', 'Terms & Conditions')
]);

$this->params['h1'] = Yii::t('content', 'Terms & Conditions');

?>