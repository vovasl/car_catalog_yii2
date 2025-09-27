<?php

/**
 * @var View $this
 */

use app\widgets\LanguageDropdown;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;
use app\widgets\Menu;

$js = <<<JS

// Select language
$('#wo-lang').on('change', function (e) {
    window.location.href = $(this).val();
    console.log($(this).val());
});

JS;

$this->registerJs($js, View::POS_READY);

?>

<!-- HEADER START -->
<header class="wo-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="wo-header__content">
                    <div class="wo-logo">
                        <a href="<?= Url::to([Yii::$app->homeUrl]); ?>">
                            <?= Html::img('/images/logo.png', ['alt' => Yii::t('layout', 'Logo')]); ?>
                        </a>
                    </div>
                    <div class="wo-header-nav-center">
                        <nav class="navbar-expand-xl">
                            <button class="navbar-toggler wo-btn-small" type="button" data-toggle="collapse" data-target="#jbMainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                                <i class="lnr lnr-menu"></i>
                            </button>
                            <div id="jbMainNavbar" class="collapse navbar-collapse">
                                <?= Menu::widget([
                                    'options' => [
                                        'class' => 'navbar-nav wo-navbarnav',
                                    ],
                                    'items' => [
                                        ['label' => Yii::t('layout', 'Home'), 'url' => [Yii::$app->homeUrl]],
                                        ['label' => Yii::t('layout', 'Catalog'), 'url' => ['/catalog/index']],
                                        ['label' => Yii::t('layout', 'Blog'), 'url' => ['/blog/index']],
                                    ]
                                ]);
                                ?>
                            </div>
                        </nav>
                        <div class="wo-header-btns">
                            <form method="get" action="<?= Url::to([Yii::$app->homeUrl]); ?>">
                                <input type="text" class="wo-btn wo-compare-btn" name="searchvin" placeholder="<?= Yii::t('car', 'Write VIN'); ?>">
                                <a href="#" class="wo-btn search-button-vn search-vin"><?= Yii::t('car', 'Search'); ?></a>
                            </form>
                        </div>
                    </div>
                    <div class="wo-header-user">
                        <div class="wo-user">
                            <div class="wo-topbarcontent__selecter">
                                <div class="wo-select">
                                    <?= LanguageDropdown::widget([
                                        'options' => [
                                            'class' => 'form-control',
                                            'id' => 'wo-lang'
                                        ]
                                    ]); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- HEADER END -->