<?php

/**
 * @var View $this
 * @var ActiveDataProvider $dataProvider
 */

use yii\data\ActiveDataProvider;
use yii\web\View;
use yii\widgets\ListView;

?>

<div class="wo-searchhead">
    <div class="wo-searchhead__title">
        <h2><?= Yii::t('car', 'Your Search Result'); ?></h2>
    </div>
</div>

<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'options' => ['class' => 'wo-searchresult-grid', 'tag' => 'div'],
    'itemView' => '_row',
    'itemOptions' => ['class' => 'wo-col-grid', 'tag' => 'div'],
    'layout' => "{items}<div class=\"wo-col-grid wo-col-full\"><nav class=\"wo-pagination\">{pager}</nav></div>",

    'pager' => [
        'prevPageLabel' => false,
        'nextPageLabel' => false,
        'options' => [
            'tag' => 'ul',
        ],
        'activePageCssClass' => 'wo-active'
    ]
]);?>