<?php

/**
 * @var View $this
 * @var array $search
 */

use app\helpers\CatalogHelper;
use yii\web\View;

$brand = (isset($search['brand'])) ? $search['brand'] : '';

?>

<div class="wo-brands__title">
    <h3><?= Yii::t('car', 'Popular Models'); ?></h3>
</div>
<ul class="wo-searchfilter">
    <?php foreach (CatalogHelper::popularModels($brand) as $car): ?>
        <li class="wo-searchftype">
            <div class="wo-filtertitle">
                <a href="<?= CatalogHelper::modelLink($car->brand, $car->model); ?>">
                    <h6><?= $car->brand; ?> <?= $car->model; ?></h6>
                </a>
            </div>
        </li>
    <?php endforeach; ?>
</ul>
