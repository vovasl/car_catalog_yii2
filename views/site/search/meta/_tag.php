<?php

/**
 * @var View $this
 * @var string $vin
 */

use yii\web\View;

$this->title = Yii::t('content', 'Search {vin}', [
    'vin' => $vin
]);

$this->registerMetaTag([
    'name' => 'description',
    'content' => Yii::t('content', '')
]);

$this->params['h1'] = Yii::t('content', 'Search {vin}', [
    'vin' => $vin
]);

?>