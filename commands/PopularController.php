<?php


namespace app\commands;


use app\models\PopularBrands;
use app\models\PopularModels;
use yii\base\InvalidRouteException;
use yii\console\Controller;
use yii\console\Exception;
use yii\db\Query;
use yii\helpers\Console;

class PopularController extends Controller
{

    /**
     * @throws InvalidRouteException
     * @throws Exception
     */
    public function actionCount()
    {
        \Yii::$app->runAction('popular/brands');
        \Yii::$app->runAction('popular/models');
    }

    public function actionBrands()
    {
        Console::output('Count Brands');
        $models = (new Query())
            ->select(['vehicle_brand as brand', 'COUNT(*) AS num'])
            ->from('lots')
            ->groupBy('brand')
        ;

        $i = 0;
        $count = $models->count();
        Console::startProgress($i, $count);
        foreach ($models->all() as $model) {

            /** prepare values */
            $model['brand'] = trim($model['brand']);

            /** save brand count */
            $brand = ($brand = PopularBrands::findOne(['name' => $model['brand']])) ? $brand : new PopularBrands();
            if($brand->isNewRecord) {
                $brand->name = $model['brand'];
            }
            $brand->count = $model['num'];
            $brand->save(false);

            //Console::output($model['brand'] . ' - ' . $model['num']);
            $i++;
            Console::updateProgress($i, $count);
        }
        Console::endProgress();
    }

    public function actionModels()
    {
        Console::output('Count Models');
        $models = (new Query())
            ->select(['vehicle_brand as brand', 'vehicle_model as model', 'COUNT(*) AS num'])
            ->from('lots')
            ->groupBy(['brand', 'model'])
        ;

        $i = 0;
        $count = $models->count();
        Console::startProgress($i, $count);
        foreach ($models->all() as $model) {

            /** prepare values */
            $model['brand'] = trim($model['brand']);
            $model['model'] = trim($model['model']);

            /** save model count */
            $carModel = ($carModel = PopularModels::findOne(['brand' => $model['brand'], 'model' => $model['model']])) ? $carModel : new PopularModels();
            if($carModel->isNewRecord) {
                $carModel->brand = $model['brand'];
                $carModel->model = $model['model'];
            }
            $carModel->count = $model['num'];
            $carModel->save(false);

            $i++;
            Console::updateProgress($i, $count);
        }
        Console::endProgress();
    }

}