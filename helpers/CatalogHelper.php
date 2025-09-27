<?php

namespace app\helpers;


use app\models\Car;
use app\models\PopularBrands;
use app\models\PopularModels;
use yii\db\ActiveRecord;
use yii\helpers\Url;

class CatalogHelper
{

    /**
     * @return array
     */
    public static function brands(): array
    {
        return Car::find()
            ->select('vehicle_brand')
            ->distinct()
            ->active()
            ->orderBy(['vehicle_brand' => SORT_ASC])
            ->column()
        ;
    }

    /**
     * @param string $val
     * @return string
     */
    public static function brandLink(string $val): string
    {
        return Url::to([
            'catalog/index',
            'brand' => self::prepare($val)
        ]);
    }

    /**
     * @param string $brand
     * @return array
     */
    public static function models(string $brand): array
    {
        return Car::find()
            ->select('vehicle_model')
            ->distinct()
            ->active()
            ->andWhere(['vehicle_brand' => $brand])
            ->orderBy(['vehicle_model' => SORT_ASC])
            ->column()
        ;
    }

    /**
     * @param string $brand
     * @param string $val
     * @return string
     */
    public static function modelLink(string $brand, string $val): string
    {
        return Url::to([
            'catalog/index',
            'brand' => self::prepare($brand),
            'carModel' => self::prepare($val)
        ]);
    }

    /**
     * @param string $brand
     * @param string $carModel
     * @return array
     */
    public static function years(string $brand, string $carModel): array
    {
        return Car::find()
            ->select('vehicle_year')
            ->distinct()
            ->active()
            ->andWhere([
                'vehicle_brand' => $brand,
                'vehicle_model' => $carModel
            ])
            ->orderBy(['vehicle_year' => SORT_DESC])
            ->column()
        ;
    }

    /**
     * @param string $brand
     * @param string $carModel
     * @param string $val
     * @return string
     */
    public static function yearLink(string $brand, string $carModel, string $val): string
    {
        return Url::to([
            'catalog/index',
            'brand' => self::prepare($brand),
            'carModel' => self::prepare($carModel),
            'year' => self::prepare($val)
        ]);
    }

    /**
     * @param string $val
     * @return string
     */
    public static function prepare(string $val): string
    {
        return trim(strtolower($val));
    }

    /**
     * @param int $limit
     * @return array|ActiveRecord[]
     */
    public static function popularBrands(int $limit = 16): array
    {
        return PopularBrands::find()
            ->orderBy(['count' => SORT_DESC])
            ->limit($limit)
            ->cache(60 * 60)
            ->all()
        ;
    }

    public static function popularModels($brand, $limit = 10): array
    {
        $query = PopularModels::find();
        if(!empty($brand)) $query->where(['brand' => $brand]);
        $query->orderBy(['count' => SORT_DESC]);
        $query->limit($limit);
        $query->cache(60 * 60);
        return $query->all();
    }

    /**
     * @param string $brand
     * @return Car[]|array
     */
    public static function popularCars(string $brand): array
    {
        $limit = 9;

        return Car::find()
            ->active()
            ->andWhere(['vehicle_brand' => $brand])
            ->orderBy(['vehicle_id' => SORT_DESC])
            ->limit($limit)
            ->cache(60 * 60)
            ->all()
        ;
    }

    /**
     * @param int $limit
     * @return Car[]|array
     */
    public static function newCars(int $limit = 20): array
    {
        return Car::find()
            ->active()
            ->orderBy(['vehicle_id' => SORT_DESC])
            ->limit($limit)
            ->offset(5)
            //->cache(60 * 60)
            ->all()
        ;
    }

    /**
     * @param array $options
     * @return array
     */
    public static function options(array $options): array
    {
        $data = [];
        foreach ($options as $option) {
            $data[] = [
                'val' => CatalogHelper::prepare($option),
                'text' => $option
            ];
        }

        return $data;
    }

    /**
     * @return string[][]
     */
    public static function rowSpecification(): array
    {
        return [
            [
                'value' => 'vehicle_vin',
            ],
            [
                'value' => 'vehicleBrandLink',
            ],
            [
                'value' => 'vehicleModelLink',
            ],
        ];
    }

    /**
     * @param string $val
     * @param string $current
     * @return string
     */
    public static function selected(string $current, string $val): string
    {
        return $current == self::prepare($val) ? 'selected="selected"' : '';
    }

}