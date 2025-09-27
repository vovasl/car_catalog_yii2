<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'name' => 'Wheel Spot',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'language' => 'en',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'i18n' => [
            'translations' => [
                '*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                ],
            ],
        ],
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'LDixAx8Duxh4RwXsDKQuo9GHP8F3OYyn',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            // send all mails to a file by default.
            'useFileTransport' => true,
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'class' => 'codemix\localeurls\UrlManager',
            'languages' => ['en', 'es'],
            'enableLanguagePersistence' => false,
            'enableLanguageDetection' => false,
            'showScriptName' => false,
            'suffix' => '/',
            'normalizer' => [
                'class' => 'yii\web\UrlNormalizer',
            ],
            'rules' => [

                // catalog page with filter and pagination
                '/auction-price-history/brand:<brand:.+>/model:<carModel:.+>/year:<year:\d+>/page-<page:\d+>' => '/catalog/index',
                '/auction-price-history/brand:<brand:.+>/model:<carModel:.+>/page-<page:\d+>' => '/catalog/index',
                '/auction-price-history/brand:<brand:.+>/page-<page:\d+>' => '/catalog/index',
                '/auction-price-history/page-<page:\d+>' => '/catalog/index',

                // catalog page with filter
                '/auction-price-history/brand:<brand:.+>/model:<carModel:.+>/year:<year:\d+>' => '/catalog/index',
                '/auction-price-history/brand:<brand:.+>/model:<carModel:.+>' => '/catalog/index',
                '/auction-price-history/brand:<brand:.+>' => '/catalog/index',
                '/auction-price-history' => '/catalog/index',
                '/catalog/search' => '/catalog/search',
                '/catalog/car-model' => '/catalog/car-model',
                '/catalog/year' => '/catalog/year',

                // car page
                //'/<vin:\w+>-<brand:.+>-<carModel:.+>-<year:\d+>' => '/car/index',

                // blog
                '/blog/page-<page:\d+>' => '/blog/index',
                '/blog/<slug:.+>' => '/blog/view',
                '/blog' => '/blog/index',

                // site pages
                '/terms-conditions' => '/site/terms',
                '/privacy-policy' => '/site/privacy',
                '/contact' => '/site/contact',

                // images
                [
                    'pattern' => 'uploads/<lot:\d+>/<auction:.+>/<image:.+>',
                    'route' => '/car/images',
                    'suffix' => '',
                ],

                '<url:.+>' => '/car/index',
            ],
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        'allowedIPs' => ['127.0.0.1', '::1', '*'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;
