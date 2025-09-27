<?php

/**
 * @var View $this
 */

use yii\web\View;

$this->title = Yii::t('content', 'Copart and IAAI VIN Check, Bid History, and Auction Results');

$this->registerMetaTag([
    'name' => 'description',
    'content' => Yii::t('content', 'Get complete vehicle transparency with our Copart and IAAI VIN Check. Dive into detailed Bid History and uncover Auction Results for informed decision-making')
]);

$this->params['h1'] = Yii::t('content', 'IAAI & Copart Auction Results')

?>