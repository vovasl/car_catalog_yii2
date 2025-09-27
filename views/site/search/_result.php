<?php

/**
 * @var View $this
 * @var Car $model
 * @var string $vin
 */

use app\models\Car;
use yii\web\View;

?>

<div class="wo-searchhead">
    <div class="wo-searchhead__title">
        <h2><?= Yii::t('car', 'Your Search Result'); ?></h2>
    </div>
</div>
<div class="wo-searchresult-grid">
    <div class="wo-col-grid">
        <?php if(!is_null($model)): ?>
            <?= $this->render('../../catalog/index/_row', ['model' => $model]); ?>
        <?php else: ?>
            <?= Yii::t('car', 'No results found'); ?>
        <?php endif; ?>
    </div>
</div>
