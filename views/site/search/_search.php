<?php

/**
 * @var View $this
 * @var string $vin
 */

use yii\helpers\Url;
use yii\web\View;

?>

<form class="wo-themeform wo-bannerform" method="get" action="<?= Url::to([Yii::$app->homeUrl]); ?>">
    <fieldset>
        <div class="wo-group-wrap">
            <div class="form-group wo-formradio">
                <label class="wo-titleinput"><?= Yii::t('car', 'Write Vin'); ?>:</label>
                <input type="text" name="searchvin" class="form-control" placeholder="<?= Yii::t('car', 'Search by VIN'); ?>" value="<?= $vin; ?>">
            </div>
            <div class="form-group wo-form-btn">
                <a href="#" class="wo-searchntn search-vin"><i class="ti-search"></i></a>
            </div>
        </div>
    </fieldset>
</form>
