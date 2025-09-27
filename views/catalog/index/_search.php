<?php

/**
 * @var View $this
 * @var array $search
 */

use app\helpers\CatalogHelper;
use yii\helpers\Url;
use yii\web\View;

$this->render('js/_search');

?>

<form class="wo-themeform wo-bannerform car-search-form" method="get" action="<?= Url::to(['catalog/search']); ?>" data-action-vin="<?= Url::to([Yii::$app->homeUrl]); ?>">
    <fieldset>
        <div class="wo-group-wrap">
            <div class="form-group wo-formradio">
                <label class="wo-titleinput"><?= Yii::t('car', 'Write Vin'); ?>:</label>
                <input type="text" class="form-control" name="searchvin" placeholder="<?= Yii::t('car', 'Search by VIN'); ?>">
            </div>
            <div class="form-group ">
                <label class="wo-titleinput"><?= Yii::t('car', 'Brand'); ?>:</label>
                <div class="wo-select">
                    <select id="vehicle-condition1" class="form-control" name="brand">
                        <option value=""><?= Yii::t('car', 'Choose Brand'); ?></option>
                        <?php foreach (CatalogHelper::brands() as $brand): ?>
                            <?php $selected = (isset($search['brand'])) ? CatalogHelper::selected($search['brand'], $brand) : ''; ?>
                            <option value="<?= CatalogHelper::prepare($brand); ?>" <?= $selected ?>><?= $brand; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group ">
                <label class="wo-titleinput"><?= Yii::t('car', 'Model'); ?>:</label>
                <div class="wo-select">
                    <select id="vehicle-condition2" class="form-control" name="carModel" <?php if(!isset($search['brand'])) echo 'disabled'; ?>>
                        <option value=""><?= Yii::t('car', 'Choose Model'); ?></option>
                        <?php if(isset($search['brand'])): ?>
                            <?php foreach (CatalogHelper::models($search['brand']) as $carModel): ?>
                                <?php $selected = (isset($search['carModel'])) ? CatalogHelper::selected($search['carModel'], $carModel) : ''; ?>
                                <option value="<?= CatalogHelper::prepare($carModel); ?>" <?= $selected ?>><?= $carModel; ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="wo-titleinput"><?= Yii::t('car', 'Year'); ?>:</label>
                <div class="wo-select">
                    <select id="vehicle-condition3" class="form-control" name="year" <?php if(!isset($search['carModel'])) echo 'disabled'; ?>>
                        <option value=""><?= Yii::t('car', 'Choose Year'); ?></option>
                        <?php if(isset($search['carModel'])): ?>
                            <?php foreach (CatalogHelper::years($search['brand'], $search['carModel']) as $year): ?>
                                <?php $selected = (isset($search['year'])) ? CatalogHelper::selected($search['year'], $year) : ''; ?>
                                <option value="<?= CatalogHelper::prepare($year); ?>" <?= $selected ?>><?= $year; ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
            <div class="form-group wo-form-btn">
                <a href="#" class="wo-searchntn car-search"><i class="ti-search"></i></a>
            </div>
        </div>
    </fieldset>
</form>

