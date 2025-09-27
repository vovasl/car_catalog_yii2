<?php


namespace app\commands;


use app\models\Car;
use yii\console\Controller;
use yii\helpers\Console;

class CarController extends Controller
{

    public function actionUrl()
    {
        Console::output('Url');
        $models = Car::find();

        $i = 0;
        $count = $models->count();
        Console::startProgress($i, $count);
        foreach ($models->all() as $model) {

            $link = [
                self::prepareUrlField($model->vehicle_vin),
                self::prepareUrlField($model->vehicle_brand),
                self::prepareUrlField($model->vehicle_model),
                self::prepareUrlField($model->vehicle_year),
            ];

            $model->vehicle_url = implode('-', $link);
            $model->save();

            $i++;
            Console::updateProgress($i, $count);

            //break;
        }
        Console::endProgress();
    }

    /**
     * @param $val
     * @return string
     */
    public static function prepareUrlField($val): string
    {
        $val = trim(strtolower($val));
        $val = str_replace([' '], ['-'], $val);

        return $val;
    }

}