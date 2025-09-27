<?php

namespace app\models\query;

use app\models\Car;
use yii\db\ActiveRecord;

/**
 * This is the ActiveQuery class for [[\app\models\Car]].
 *
 * @see \app\models\Car
 */
class CarQuery extends \yii\db\ActiveQuery
{

    /**
     * @return CarQuery
     */
    public function active(): CarQuery
    {
        /*
        $this->andWhere(['is not', 'vehicle_brand', null]);
        $this->andWhere(['is not', 'vehicle_model', null]);
        $this->andWhere(['is not', 'vehicle_year', null]);
        $this->andWhere(['is not', 'vehicle_vin', null]);
        */
        return $this;
    }

    /**
     * {@inheritdoc}
     * @return Car[]|array
     */
    public function all($db = null): array
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return array|ActiveRecord|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
