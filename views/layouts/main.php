<?php

/**
 * @var View $this
 * @var string $content
 */

use yii\web\View;
use app\assets\AppAsset;
use yii\bootstrap5\Html;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'shortcut icon', 'href' => Yii::getAlias('@web/images/favicon.png')]);

?>
<?php $this->beginPage() ?>

<!DOCTYPE html>
<!--[if lt IE 7]>		<html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>			<html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>			<html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!-->
<html lang="<?= Yii::$app->language ?>" class="no-js">
<!--<![endif]-->

<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>

<body>

<?php $this->beginBody() ?>

<?= $this->render('elements/preloader'); ?>

<?= $this->render('elements/header'); ?>

<!-- MAIN START -->
<?= $content ?>
<!-- MAIN END -->

<?= $this->render('elements/footer'); ?>

<?php $this->endBody() ?>

</body>

</html>

<?php $this->endPage() ?>
