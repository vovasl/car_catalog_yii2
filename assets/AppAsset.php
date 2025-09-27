<?php
/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\assets;

use yii\web\AssetBundle;

/**
 * Main application asset bundle.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/bootstrap.min.css',
        'css/fontawesome/all.min.css',
        'css/linearicons.css',
        'css/themify-icons.css',
        'css/bootstrap-slider.min.css',
        'css/owl.carousel.min.css',
        'css/select2.min.css',
        'css/jquery.mCustomScrollbar.min.css',
        'css/main.css',
    ];
    public $js = [
        'js/vendor/jquery-library.js',
        'js/vendor/bootstrap-slider.min.js',
        'js/vendor/bootstrap.min.js',
        'js/vendor/popper.js',
        'js/vendor/tippy.js',
        'js/vendor/appear.js',
        'js/vendor/countTo.js',
        'js/vendor/select2.min.js',
        'js/vendor/jquery.mCustomScrollbar.concat.min.js',
        'js/vendor/owl.carousel.min.js',
        'js/wheelon-slider.min.js',
        'js/vendor/particles.min.js',
        'js/main.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        //'yii\bootstrap5\BootstrapAsset'
    ];
}
