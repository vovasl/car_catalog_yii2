<?php


namespace app\helpers;


use app\models\Car;

class IndexHelper
{

    /**
     * @return array
     */
    public static function popularBrands(): array
    {
        return [
            [
                'name' => 'TOYOTA',
            ],
            [
                'name' => 'CHEVROLET',
            ],
            [
                'name' => 'Nissan',
            ],
            [
                'name' => 'FORD',
            ],
            [
                'name' => 'HONDA',
            ],
            [
                'name' => 'Kia',
            ],
            [
                'name' => 'Hyundai',
            ],
            [
                'name' => 'JEEP',
            ],
            [
                'name' => 'DODGE',
            ],
            [
                'name' => 'Ram',
            ],
            [
                'name' => 'SUBARU',
            ],
            [
                'name' => 'VOLKSWAGEN',
            ],
            [
                'name' => 'Gmc',
            ],
            [
                'name' => 'BMW',
            ],
            [
                'name' => 'MERCEDES-BENZ',
            ],
        ];
    }

    /**
     * @return array
     */
    public static function popularModels(): array
    {
        return [
            [
                'brand' => 'TOYOTA',
                'model' => 'COROLLA',
            ],
            [
                'brand' => 'TOYOTA',
                'model' => 'CAMRY',
            ],
            [
                'brand' => 'NISSAN',
                'model' => 'SENTRA',
            ],
            [
                'brand' => 'NISSAN',
                'model' => 'ALTIMA',
            ],
            [
                'brand' => 'HYUNDAI',
                'model' => 'ELANTRA',
            ],
            [
                'brand' => 'CHEVROLET',
                'model' => 'Equinox',
            ],
            [
                'brand' => 'Nissan',
                'model' => 'Rogue',
            ],
            [
                'brand' => 'TOYOTA',
                'model' => 'RAV4',
            ],
            [
                'brand' => 'CHEVROLET',
                'model' => 'MALIBU',
            ],
            [
                'brand' => 'HONDA',
                'model' => 'CIVIC',
            ],
            [
                'brand' => 'Ram',
                'model' => '1500',
            ],
            [
                'brand' => 'Kia',
                'model' => 'Forte',
            ],
            [
                'brand' => 'JEEP',
                'model' => 'CHEROKEE',
            ],
            [
                'brand' => 'Dodge',
                'model' => 'Charger',
            ],
            [
                'brand' => 'CHEVROLET',
                'model' => 'Silverado',
            ],
        ];
    }

    /**
     * @return array[]
     */
    public static function topBrands(): array
    {
        return [
            [
                'name' => 'MAZDA',
                'icon' => 'img-01.png'
            ],
            [
                'name' => 'MITSUBISHI',
                'icon' => 'img-02.png'
            ],
            [
                'name' => 'LEXUS',
                'icon' => 'img-03.png'
            ],
            [
                'name' => 'TESLA',
                'icon' => 'img-04.png'
            ],
            [
                'name' => 'BUICK',
                'icon' => 'img-05.png'
            ],
            [
                'name' => 'AUDI',
                'icon' => 'img-06.png'
            ],
            [
                'name' => 'CHRYSLER',
                'icon' => 'img-01.png'
            ],
            [
                'name' => 'INFINITI',
                'icon' => 'img-05.png'
            ],
            [
                'name' => 'ACURA',
                'icon' => 'img-02.png'
            ],
            [
                'name' => 'CADILLAC',
                'icon' => 'img-03.png'
            ],
            [
                'name' => 'LAND ROVER',
                'icon' => 'img-04.png'
            ],
            [
                'name' => 'VOLVO',
                'icon' => 'img-05.png'
            ],
        ];
    }

    /**
     * @param int $limit
     * @return array
     */
    public static function slider(int $limit = 5): array
    {
        return Car::find()
            ->active()
            ->orderBy(['vehicle_id' => SORT_DESC])
            ->limit($limit)
            ->cache(60 * 60)
            ->all()
        ;
    }

}