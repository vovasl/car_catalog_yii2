<?php

namespace app\controllers;


use app\helpers\CarHelper;
use Yii;
use yii\console\Response;
use yii\db\ActiveRecord;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\Car;

class CarController extends Controller
{

    /**
     * @param $url
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionIndex($url): string
    {
        Yii::$app->params['language'] = Yii::$app->language == 'en-US' ? '' : Yii::$app->language;
        //$model = $this->findModel($brand, $carModel, $year, $vin);
        $model = $this->findModelByUrl($url);
        return $this->render('index', [
            'model' => $model
        ]);
    }

    /**
     * @param int $lot
     * @param string $auction
     * @param string $image
     * @return Response|\yii\web\Response
     * @throws NotFoundHttpException
     */
    public function actionImages(int $lot, string $auction, string $image)
    {
        /** parse image name */
        $name = explode(CarHelper::IMG_NAME_SEPARATOR, $image);

        /** get vin */
        if(empty($name[0])) {
            throw new NotFoundHttpException(Yii::t('layout', 'The requested image does not exist'));
        }
        $vin = $name[0];

        /** get model */
        if(!$model = Car::find()->where(['vehicle_vin' => $vin])->one()) {
            throw new NotFoundHttpException(Yii::t('layout', 'The requested image does not exist'));
        }

        /** get image key */
        $key = CarHelper::getPicKey($image);
        if($key === false) {
            throw new NotFoundHttpException(Yii::t('layout', 'The requested image does not exist'));
        }

        /** get image  */
        $image = CarHelper::getPic($auction, $model->getImage($key));

        /** response */
        $response = \Yii::$app->response;
        $response->format = yii\web\Response::FORMAT_RAW;
        $response->headers->add('content-type', 'image/jpg');
        $response->data = file_get_contents($image);

        return $response;
    }

    /**
     * @throws NotFoundHttpException
     */
    protected function findModel(string $brand, string $carModel, int $year, string $vin)
    {
        $brand = CarHelper::getLinkVal($brand);
        $carModel = CarHelper::getLinkVal($carModel);
        $model = Car::find()
            ->andWhere([
                'vehicle_url' => $vin
            ])
            ->one()
        ;
        if ($model !== null && strtolower($model->vehicle_brand) == $brand && strtolower($model->vehicle_model) == $carModel && $model->vehicle_year == $year) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('layout', 'The requested car does not exist'));
    }

    /**
     * @param string $url
     * @return array|ActiveRecord
     * @throws NotFoundHttpException
     */
    protected function findModelByUrl(string $url)
    {
        $model = Car::find()
            ->andWhere([
                'vehicle_url' => $url
            ])
            ->one()
        ;
        if ($model) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('layout', 'The requested car does not exist'));
    }

}