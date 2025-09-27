<?php

/**
 * @var View $this
 */

use app\helpers\CatalogHelper;
use yii\helpers\Url;
use yii\web\View;

$this->render('../../../catalog/index/js/_search');

?>

<form class="wo-themeform wo-bannerform car-search-form" method="get" action="<?= Url::to(['catalog/search']); ?>" data-action-vin="<?= Url::to([Yii::$app->homeUrl]); ?>">
    <fieldset>
        <div class="form-group">
            <label class="wo-titleinput"><?= Yii::t('car', 'Search VIN'); ?>:</label>
            <input type="text" class="form-control" name="searchvin" placeholder="<?= Yii::t('car', 'Write Vin'); ?>">
        </div>
        <div class="form-group">
            <label class="wo-titleinput"><?= Yii::t('car', 'Brand'); ?>:</label>
            <div class="wo-select">
                <select id="vehicle-condition1" class="form-control wo-selected" name="brand">
                    <option value=""><?= Yii::t('car', 'Choose Brand'); ?></option>
                    <?php foreach (CatalogHelper::brands() as $brand): ?>
                        <option value="<?= CatalogHelper::prepare($brand); ?>"><?= $brand; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="wo-titleinput"><?= Yii::t('car', 'Model'); ?>:</label>
            <div class="wo-select">
                <select id="vehicle-condition2" class="form-control" name="carModel" disabled>
                    <option value=""><?= Yii::t('car', 'Choose Model'); ?></option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="wo-titleinput"><?= Yii::t('car', 'Year'); ?>:</label>
            <div class="wo-select">
                <select id="vehicle-condition3" class="form-control" name="year" disabled>
                    <option value=""><?= Yii::t('car', 'Choose Year'); ?></option>
                </select>
            </div>
        </div>

        <div class="form-group wo-form-btns">
            <button type="submit" class="wo-btn car-search"><?= Yii::t('car', 'Find Cars'); ?></button>
        </div>

    </fieldset>
</form>
