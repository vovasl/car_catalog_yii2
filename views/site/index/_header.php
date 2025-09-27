<?php

/**
 * @var View $this
 */

use app\helpers\CatalogHelper;
use app\helpers\IndexHelper;
use yii\helpers\Html;
use yii\web\View;

/** get Brand links */
$brandLinks = [];
foreach (IndexHelper::popularBrands() as $brand) {
    $brandLinks[] = Html::a($brand['name'], CatalogHelper::brandLink($brand['name']));
}

/** get Car Model links */
$modelLinks = [];
foreach (IndexHelper::popularModels() as $model) {
    $modelLinks[] = Html::a("{$model['brand']} {$model['model']}", CatalogHelper::modelLink($model['brand'], $model['model']));
}

?>

<!-- BANNER START -->
<div class="wo-mainbanner-wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="wo-banner">
                    <div class="wo-banner__formwrap">
                        <div class="wo-bannertabs-wrap tab-content">
                            <div class="wo-bannertabs-content tab-pane active fade show" id="wt-skills">
                                <div class="wo-tabtitle">
                                    <h1><?= $this->params['h1'] ?></h1>
                                    <span><?= Yii::t('content', 'Search, review, and analyze vehicle history, trends, and prices on salvage cars from Copart and Impact Auto auctions. All on one platform'); ?></span>
                                </div>
                                <?= $this->render('header/_search'); ?>
                                <div class="wo-tabsfooter">
                                    <div class="wo-searches">
                                        <span><?= Yii::t('car', 'Popular Marks'); ?>:</span>
                                        <?= implode(',', $brandLinks); ?>
                                    </div>
                                </div>
                                <div class="wo-tabsfooter">
                                    <div class="wo-searches">
                                        <span><?= Yii::t('car', 'Popular Models') ?>:</span>
                                        <?= implode(',', $modelLinks); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?= $this->render('header/_slider'); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- BANNER END -->
