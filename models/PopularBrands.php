<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "popular_brands".
 *
 * @property int $id
 * @property string $name
 * @property int|null $count
 */
class PopularBrands extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'popular_brands';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['name'], 'required'],
            [['count'], 'integer'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('car', 'ID'),
            'name' => Yii::t('car', 'Name'),
            'count' => Yii::t('car', 'Count'),
        ];
    }
}
