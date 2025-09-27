<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "popular_models".
 *
 * @property int $id
 * @property string $brand
 * @property string $model
 * @property int|null $count
 */
class PopularModels extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'popular_models';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['brand', 'model'], 'required'],
            [['count'], 'integer'],
            [['brand', 'model'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('car', 'ID'),
            'brand' => Yii::t('car', 'Brand'),
            'model' => Yii::t('car', 'Model'),
            'count' => Yii::t('car', 'Count'),
        ];
    }
}
