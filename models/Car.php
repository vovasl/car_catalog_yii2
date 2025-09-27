<?php

namespace app\models;

use app\helpers\CarHelper;
use app\helpers\CatalogHelper;
use app\models\query\CarQuery;
use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * This is the model class for table "lots".
 *
 * @property int $vehicle_id ID средства передвиэения
 * @property string $vehicle_name Название
 * @property int $vehicle_group
 * @property string|null $vehicle_primary_lot
 * @property string $vehicle_url URL
 * @property string $vehicle_type
 * @property string|null $vehicle_sold Лот продан
 * @property string $vehicle_brand ID бренда
 * @property string $vehicle_model Модель
 * @property string|null $vehicle_configuration Конфигурация
 * @property int|null $vehicle_year Год
 * @property string|null $vehicle_vin VIN
 * @property int|null $vehicle_retail_value Оценочная стоимость
 * @property int|null $vehicle_repair_cost Стоимость ремонта
 * @property int|null $vehicle_odometer Пробег
 * @property string|null $vehicle_odometer_type Тип пробега
 * @property string|null $vehicle_engine Двигатель
 * @property int|null $vehicle_cylinders Количество цилиндров
 * @property string|null $vehicle_currency Валюта
 * @property string|null $vehicle_sale_date
 * @property string|null $vehicle_sale_datetime Дата продажи
 * @property string|null $vehicle_auction_date
 * @property string|null $vehicle_buynow_date
 * @property string|null $vehicle_timed_date
 * @property int|null $vehicle_price Финальная цена
 * @property string|null $vehicle_document Документы
 * @property string|null $vehicle_run_drive
 * @property string|null $vehicle_damage
 * @property string|null $vehicle_primary_damage Основное повреждение
 * @property string|null $vehicle_secondary_damage Дополнительное повреждение
 * @property string|null $vehicle_auction Аукцион
 * @property int|null $vehicle_auction_position
 * @property string|null $vehicle_auction_check_date
 * @property int|null $vehicle_stats_check
 * @property string|null $vehicle_stats_st_date
 * @property string|null $vehicle_stats_nd_date
 * @property int $vehicle_lot_id ID лота
 * @property int|null $vehicle_lot_url_id
 * @property int|null $vehicle_lot_position Позиция в аукционе
 * @property string|null $vehicle_location Площадка
 * @property string|null $vehicle_longitude Долгота площадки
 * @property string|null $vehicle_latitude Широта площадки
 * @property string|null $vehicle_location_zip ZIP код
 * @property string|null $vehicle_city Город
 * @property string|null $vehicle_region Регион
 * @property string|null $vehicle_country Страна
 * @property string|null $vehicle_transmission Коробка передач
 * @property string|null $vehicle_body Кузов
 * @property string|null $vehicle_highlight Особенности
 * @property string|null $vehicle_color Цвет
 * @property string|null $vehicle_fuel Топливо
 * @property string|null $vehicle_keys Наличие ключей
 * @property string|null $vehicle_drive Привод
 * @property string|null $vehicle_notes Комментарий
 * @property string|null $vehicle_seller Продавец
 * @property string|null $vehicle_seller_type
 * @property string|null $vehicle_status
 * @property int $vehicle_checked
 * @property int|null $vehicle_buynow_price
 * @property string|null $vehicle_check_date
 * @property string|null $vehicle_images
 * @property string|null $vehicle_parse_date
 */
class Car extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'lots';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['vehicle_name', 'vehicle_group', 'vehicle_url', 'vehicle_type', 'vehicle_brand', 'vehicle_model', 'vehicle_lot_id'], 'required'],
            [['vehicle_group', 'vehicle_year', 'vehicle_retail_value', 'vehicle_repair_cost', 'vehicle_odometer', 'vehicle_cylinders', 'vehicle_price', 'vehicle_auction_position', 'vehicle_stats_check', 'vehicle_lot_id', 'vehicle_lot_url_id', 'vehicle_lot_position', 'vehicle_checked', 'vehicle_buynow_price'], 'integer'],
            [['vehicle_sale_date', 'vehicle_sale_datetime', 'vehicle_auction_date', 'vehicle_buynow_date', 'vehicle_timed_date', 'vehicle_auction_check_date', 'vehicle_stats_st_date', 'vehicle_stats_nd_date', 'vehicle_check_date', 'vehicle_parse_date'], 'safe'],
            [['vehicle_notes', 'vehicle_images'], 'string'],
            [['vehicle_name', 'vehicle_primary_lot', 'vehicle_url', 'vehicle_type', 'vehicle_sold', 'vehicle_brand', 'vehicle_model', 'vehicle_configuration', 'vehicle_vin', 'vehicle_odometer_type', 'vehicle_engine', 'vehicle_currency', 'vehicle_document', 'vehicle_run_drive', 'vehicle_damage', 'vehicle_primary_damage', 'vehicle_secondary_damage', 'vehicle_auction', 'vehicle_location', 'vehicle_longitude', 'vehicle_latitude', 'vehicle_location_zip', 'vehicle_city', 'vehicle_region', 'vehicle_country', 'vehicle_transmission', 'vehicle_body', 'vehicle_highlight', 'vehicle_color', 'vehicle_fuel', 'vehicle_keys', 'vehicle_drive', 'vehicle_seller', 'vehicle_seller_type', 'vehicle_status'], 'string', 'max' => 250],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'vehicle_id' => Yii::t('car', 'Vehicle ID'),
            'vehicle_name' => Yii::t('car', 'Vehicle Name'),
            'vehicle_group' => Yii::t('car', 'Vehicle Group'),
            'vehicle_primary_lot' => Yii::t('car', 'Vehicle Primary Lot'),
            'vehicle_url' => Yii::t('car', 'Vehicle Url'),
            'vehicle_type' => Yii::t('car', 'Vehicle Type'),
            'vehicle_sold' => Yii::t('car', 'Vehicle Sold'),
            'vehicle_brand' => Yii::t('car', 'Vehicle Brand'),
            'vehicle_model' => Yii::t('car', 'Vehicle Model'),
            'vehicle_configuration' => Yii::t('car', 'Vehicle Configuration'),
            'vehicle_year' => Yii::t('car', 'Vehicle Year'),
            'vehicle_vin' => Yii::t('car', 'Vehicle Vin'),
            'vehicle_retail_value' => Yii::t('car', 'Vehicle Retail Value'),
            'vehicle_repair_cost' => Yii::t('car', 'Vehicle Repair Cost'),
            'vehicle_odometer' => Yii::t('car', 'Vehicle Odometer'),
            'vehicle_odometer_type' => Yii::t('car', 'Vehicle Odometer Type'),
            'vehicle_engine' => Yii::t('car', 'Vehicle Engine'),
            'vehicle_cylinders' => Yii::t('car', 'Vehicle Cylinders'),
            'vehicle_currency' => Yii::t('car', 'Vehicle Currency'),
            'vehicle_sale_date' => Yii::t('car', 'Vehicle Sale Date'),
            'vehicle_sale_datetime' => Yii::t('car', 'Vehicle Sale Datetime'),
            'vehicle_auction_date' => Yii::t('car', 'Vehicle Auction Date'),
            'vehicle_buynow_date' => Yii::t('car', 'Vehicle Buynow Date'),
            'vehicle_timed_date' => Yii::t('car', 'Vehicle Timed Date'),
            'vehicle_price' => Yii::t('car', 'Vehicle Price'),
            'vehicle_document' => Yii::t('car', 'Vehicle Document'),
            'vehicle_run_drive' => Yii::t('car', 'Vehicle Run Drive'),
            'vehicle_damage' => Yii::t('car', 'Vehicle Damage'),
            'vehicle_primary_damage' => Yii::t('car', 'Vehicle Primary Damage'),
            'vehicle_secondary_damage' => Yii::t('car', 'Vehicle Secondary Damage'),
            'vehicle_auction' => Yii::t('car', 'Vehicle Auction'),
            'vehicle_auction_position' => Yii::t('car', 'Vehicle Auction Position'),
            'vehicle_auction_check_date' => Yii::t('car', 'Vehicle Auction Check Date'),
            'vehicle_stats_check' => Yii::t('car', 'Vehicle Stats Check'),
            'vehicle_stats_st_date' => Yii::t('car', 'Vehicle Stats St Date'),
            'vehicle_stats_nd_date' => Yii::t('car', 'Vehicle Stats Nd Date'),
            'vehicle_lot_id' => Yii::t('car', 'Vehicle Lot ID'),
            'vehicle_lot_url_id' => Yii::t('car', 'Vehicle Lot Url ID'),
            'vehicle_lot_position' => Yii::t('car', 'Vehicle Lot Position'),
            'vehicle_location' => Yii::t('car', 'Vehicle Location'),
            'vehicle_longitude' => Yii::t('car', 'Vehicle Longitude'),
            'vehicle_latitude' => Yii::t('car', 'Vehicle Latitude'),
            'vehicle_location_zip' => Yii::t('car', 'Vehicle Location Zip'),
            'vehicle_city' => Yii::t('car', 'Vehicle City'),
            'vehicle_region' => Yii::t('car', 'Vehicle Region'),
            'vehicle_country' => Yii::t('car', 'Vehicle Country'),
            'vehicle_transmission' => Yii::t('car', 'Vehicle Transmission'),
            'vehicle_body' => Yii::t('car', 'Vehicle Body'),
            'vehicle_highlight' => Yii::t('car', 'Vehicle Highlight'),
            'vehicle_color' => Yii::t('car', 'Vehicle Color'),
            'vehicle_fuel' => Yii::t('car', 'Vehicle Fuel'),
            'vehicle_keys' => Yii::t('car', 'Vehicle Keys'),
            'vehicle_drive' => Yii::t('car', 'Vehicle Drive'),
            'vehicle_notes' => Yii::t('car', 'Vehicle Notes'),
            'vehicle_seller' => Yii::t('car', 'Vehicle Seller'),
            'vehicle_seller_type' => Yii::t('car', 'Vehicle Seller Type'),
            'vehicle_status' => Yii::t('car', 'Vehicle Status'),
            'vehicle_checked' => Yii::t('car', 'Vehicle Checked'),
            'vehicle_buynow_price' => Yii::t('car', 'Vehicle Buynow Price'),
            'vehicle_check_date' => Yii::t('car', 'Vehicle Check Date'),
            'vehicle_images' => Yii::t('car', 'Vehicle Images'),
            'vehicle_parse_date' => Yii::t('car', 'Vehicle Parse Date'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return CarQuery the active query used by this AR class.
     */
    public static function find(): query\CarQuery
    {
        return new CarQuery(get_called_class());
    }

    /**
     * @return Car[]|array
     */
    public function getSimilar(): array
    {
        $limit = 3;

        $down = self::find()
            ->where(['<', 'vehicle_id', $this->vehicle_id])
            ->orderBy(['vehicle_id' => SORT_DESC])
            ->limit($limit)
            ->all();
        ;
        $up = self::find()
            ->where(['>', 'vehicle_id', $this->vehicle_id])
            ->orderBy(['vehicle_id' => SORT_ASC])
            ->limit($limit)
            ->all()
        ;

        return ArrayHelper::merge($down, $up);
    }

    /**
     * @return string
     */
    public function getCatalogName(): string
    {
        return "{$this->vehicle_vin} {$this->vehicle_brand} {$this->vehicle_model} {$this->vehicle_year}";
    }

    /**
     * @return array
     */
    public function getImages(): array
    {
        $items = json_decode($this->vehicle_images, 1);
        return (isset($items['images'])) ? $items['images'] : $items;
    }

    /**
     * @param int $limit
     * @return array
     */
    public function getCatalogImages(int $limit = 3): array
    {
        $items = $this->getImages();
        return (count($items) > $limit) ? array_slice($items, 0, $limit) : $items;
    }

    /**
     * @return string
     */
    public function getMainImage(): string
    {
        return $this->getImagePath(0);
    }

    /**
     * @param int $key
     * @return string
     */
    public function getImagePath(int $key): string
    {
        $folder = CarHelper::IMG_FOLDER;
        $separator = CarHelper::IMG_NAME_SEPARATOR;

        /** file name */
        $file = "{$this->vehicle_vin}{$separator}{$key}.jpg";

        return Url::base('https') . "/{$folder}/{$this->vehicle_lot_id}/{$this->vehicle_auction}/{$file}";
    }

    /**
     * @param int $k
     * @return string
     */
    public function getImage(int $k): string
    {
        $images = $this->getImages();
        return (!empty($images[$k])) ? $images[$k] : '';
    }

    /**
     * @return string
     */
    public function getOutputOdometer(): string
    {
        return "{$this->vehicle_odometer} " . Yii::t('car', 'mil');
    }

    /**
     * @return string
     */
    public function getOutputSaleDate(): string
    {
        return date('d.m.y', strtotime($this->vehicle_sale_date));
    }

    /**
     * @return string
     */
    public function getOutputOdometerWithType(): string
    {
        return $this->getOutputOdometer() . ' ' . $this->vehicle_odometer_type;
    }

    /**
     * @return string
     */
    public function getOutputSellerWithType(): string
    {
        return "{$this->vehicle_seller_type} {$this->vehicle_seller}";
    }

    /**
     * @return string
     */
    public function getOutputPriceAfter(): string
    {
        return "{$this->vehicle_price}$";
    }

    /**
     * @return string
     */
    public function getOutputPriceBefore(): string
    {
        return "\${$this->vehicle_price}";
    }

    /**
     * @return string
     */
    public function getOutputDamage(): string
    {
        return "{$this->vehicle_primary_damage} {$this->vehicle_secondary_damage}";
    }

    /**
     * @return string
     */
    public function getVehicleBrandLink(): string
    {
        return Html::a($this->vehicle_brand, CatalogHelper::brandLink($this->vehicle_brand));
    }

    /**
     * @return string
     */
    public function getVehicleModelLink(): string
    {
        return Html::a($this->vehicle_model, CatalogHelper::modelLink($this->vehicle_brand, $this->vehicle_model));
    }

}
