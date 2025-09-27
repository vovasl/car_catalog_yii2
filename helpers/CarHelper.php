<?php

namespace app\helpers;


use app\models\Car;
use Yii;
use yii\helpers\Html;
use yii\helpers\Url;

class CarHelper
{

    CONST IMG_NAME_SEPARATOR = '-';
    CONST IMG_FOLDER = 'uploads';
    CONST TEXT = 'text';
    CONST SEARCH = ['-', ' '];
    CONST REPLACE = ['_', '+'];

    /**
     * @return array[]
     */
    public static function details(): array
    {
        return [
            [
                'name' => Yii::t('car', 'Brand'),
                'value' => 'vehicle_brand',
            ],
            [
                'name' => Yii::t('car', 'Model'),
                'value' => 'vehicleModelLink'
            ],
            [
                'name' => Yii::t('car', 'Year'),
                'value' => 'vehicle_year',
            ],
            [
                'name' => Yii::t('car', 'VIN'),
                'value' => 'vehicle_vin',
            ],
            [
                'name' => Yii::t('car', 'Date'),
                'value' => 'outputSaleDate',
            ],
            [
                'name' => Yii::t('car', 'Seller'),
                'value' => 'vehicle_seller',
            ],
            [
                'name' => Yii::t('car', 'Retail value'),
                'value' => 'vehicle_retail_value',
            ],
            [
                'name' => Yii::t('car', 'Repair value'),
                'value' => 'vehicle_repair_cost',
            ],
            [
                'name' => Yii::t('car', 'Sale document'),
                'value' => 'vehicle_document',
            ],
        ];
    }

    /**
     * @return array[]
     */
    public static function mainSpecifications(): array
    {
        return [
            [
                'name' => Yii::t('car', 'VIN'),
                'value' => 'vehicle_vin',
                'icon' => 'img-03.png',
            ],
            [
                'name' => Yii::t('car', 'Model Year'),
                'value' => 'vehicle_year',
                'icon' => 'img-01.png',
            ],
            [
                'name' => Yii::t('car', 'Total Drove'),
                'value' => 'outputOdometer',
                'icon' => 'img-02.png',
            ],
            [
                'name' => Yii::t('car', 'Transmission'),
                'value' => 'vehicle_transmission',
                'icon' => 'img-04.png',
            ],
            [
                'name' => Yii::t('car', 'Engine Capacity'),
                'value' => 'vehicle_fuel',
                'icon' => 'img-05.png',
            ],
        ];
    }

    /**
     * @return string[][]
     */
    public static function specifications(): array
    {
        return [
            [
                'name' => Yii::t('car', 'Engine Capacity'),
                'value' => 'outputOdometer',
                'icon' => 'img-01.png',
            ],
            [
                'name' => Yii::t('car', 'Fuel'),
                'value' => 'vehicle_fuel',
                'icon' => 'img-05.png',
            ],
            [
                'name' => Yii::t('car', 'Color'),
                'value' => 'vehicle_color',
                'icon' => 'img-02.png',
            ],
            [
                'name' => Yii::t('car', 'Keys'),
                'value' => 'vehicle_keys',
                'icon' => 'img-07.png',
            ],
            [
                'name' => Yii::t('car', 'Body Type'),
                'value' => 'vehicle_body',
                'icon' => 'img-03.png',
            ],
            [
                'name' => Yii::t('car', 'Transmission'),
                'value' => 'vehicle_transmission',
                'icon' => 'img-08.png',
            ],
            [
                'name' => Yii::t('car', 'Engine'),
                'value' => 'vehicle_engine',
                'icon' => 'img-04.png',
            ],
            [
                'name' => Yii::t('car', 'Drive line'),
                'value' => 'vehicle_drive',
                'icon' => 'img-09.png',
            ],
            [
                'name' => Yii::t('car', 'Damage'),
                'value' => 'outputDamage',
                'icon' => 'img-05.png',
            ],
            [
                'name' => Yii::t('car', 'Auction'),
                'value' => 'vehicle_auction',
                'icon' => 'img-10.png',
            ],
            [
                'name' => Yii::t('car', 'Location'),
                'value' => 'vehicle_location',
                'icon' => 'img-10.png',
            ],
            [
                'name' => Yii::t('car', 'Seller'),
                'value' => 'vehicle_seller',
                'icon' => 'img-10.png',
            ],
        ];
    }

    /**
     * @return string[][]
     */
    public static function catalogSpecifications(): array
    {
        return [
            [
                'value' => 'outputOdometer',
                'icon' => 'img-01.png',
            ],
            [
                'value' => 'vehicle_transmission',
                'icon'  => 'img-02.png',
            ],
            [
                'value' => 'vehicle_fuel',
                'icon' => 'img-03.png',
            ],
            [
                'value' => 'vehicle_drive',
                'icon' => 'img-04.png',
            ]
        ];
    }

    /**
     * @return array[]
     */
    public static function indexSliderSpecifications(): array
    {
        return [
            [
                'name' => Yii::t('car', 'Model Year'),
                'value' => 'vehicle_year',
                'icon' => 'img-01.png',
            ],
            [
                'name' => Yii::t('car', 'Total Drove'),
                'value' => 'outputOdometer',
                'icon' => 'img-02.png',
            ],
            [
                'name' => Yii::t('car', 'Fuel'),
                'value' => 'vehicle_fuel',
                'icon' => 'img-03.png',
            ],
            [
                'name' => Yii::t('car', 'Transmission'),
                'value' => 'vehicle_transmission',
                'icon' => 'img-04.png',
            ],
            [
                'name' => Yii::t('car', 'Engine Capacity'),
                'value' => 'vehicle_engine',
                'icon' => 'img-05.png',
            ],
        ];
    }

    /**
     * @param Car $model
     * @return string
     */
    public static function link(Car $model): string
    {
        return Url::to([
            'car/index',
            'url' => $model->vehicle_url,
        ]);
        /*
        return Url::to([
            'car/index',
            'brand' => self::setLinkVal($model->vehicle_brand),
            'carModel' => self::setLinkVal($model->vehicle_model),
            'year' => trim($model->vehicle_year),
            'vin' => trim(strtolower($model->vehicle_vin)),
        ]);
        */
    }

    /**
     * @param $val
     * @return string
     */
    public static function setLinkVal($val): string
    {
        return trim(strtolower(str_replace(self::SEARCH, self::REPLACE, $val)));
    }

    /**
     * @param $val
     * @return string
     */
    public static function getLinkVal($val): string
    {
        return str_replace(self::REPLACE, self::SEARCH, $val);
    }

    /**
     * @param $val
     * @return bool
     */
    public static function notEmpty($val): bool
    {
        return (!empty($val) || $val === 0);
    }

    /**
     * @param array $data
     * @param Car $model
     * @param string $field
     * @return array
     */
    public static function getDataModel(array $data, Car $model, string $field): array
    {
        $items = [];
        foreach ($data as $item) {
            if(self::notEmpty($model->{$item[$field]})) {
                $items[] = $item;
            }
        }

        return$items;
    }

    /**
     * @param string $name
     * @return false|string
     */
    public static function getPicKey(string $name)
    {
        $pattern = '#-(\d+)\.#';
        preg_match($pattern, $name, $matches);
        $key = (isset($matches[1])) ? $matches[1] : false;

        return $key;
    }

    /**
     * @param $auction
     * @param $name
     * @return string
     */
    public static function getPic($auction, $name): string
    {
        switch ($auction) {
            case 'copart':
                return "https://cs.copart.com/v1/AUTH_svc.pdoc00001/{$name}";
            case 'iaai':
                return "https://vis.iaai.com/resizer?imageKeys={$name}&width=640&height=480";
            case 'manheim':
                return "https://images.cdn.manheim.com/{$name}";
            default:
                return '';
        }
    }

    /**
     * @return Car[]|array
     */
    public static function getNew(): array
    {
        $limit = 40;
        return Car::find()
            ->orderBy(['vehicle_id' => SORT_DESC])
            ->limit($limit)
            ->all()
        ;
    }

    /**
     * @return array
     */
    public static function getNewLinks(): array
    {
        $models = \Yii::$app->cache->getOrSet(md5('new_vins'), function () {
            return self::getNew();
        }, 600);

        $links = [];
        foreach ($models as $model) {
            $links[] = Html::a($model->vehicle_vin, CarHelper::link($model));
        }

        return $links;
    }

}