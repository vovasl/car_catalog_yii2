<?php


namespace app\controllers;

use app\helpers\CatalogHelper;
use app\models\Car;
use Yii;
use yii\helpers\Url;
use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\Response;

class CatalogController extends Controller
{

    /**
     * @param string|null $brand
     * @param string|null $carModel
     * @param int|null $year
     * @return string
     */
    public function actionIndex(string $brand = null, string $carModel = null, int $year = null): string
    {
        $query = Car::find()->active();

        /** filter */
        if(!is_null($brand)) $query->andWhere(['vehicle_brand' => $brand]);
        if(!is_null($carModel)) $query->andWhere(['vehicle_model' => $carModel]);
        if(!is_null($year)) $query->andWhere(['vehicle_year' => $year]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'vehicle_id' => SORT_DESC,
                ]
            ],
            'pagination' => [
                'defaultPageSize' => 20,
            ]
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'search' => Yii::$app->request->get(),
        ]);
    }

    /**
     * @return Response
     */
    public function actionSearch(): Response
    {
        $url = Url::to([
            'catalog/index',
            'brand' => Yii::$app->request->get('brand'),
            'carModel' => Yii::$app->request->get('carModel'),
            'year' => Yii::$app->request->get('year'),
        ]);
        return $this->redirect($url);
    }

    /**
     * @return array
     */
    public function actionCarModel(): array
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $models = CatalogHelper::models(Yii::$app->request->post('brand'));

            return CatalogHelper::options($models);
        }

    }

    /**
     * @return array
     */
    public function actionYear(): array
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $models = CatalogHelper::years(Yii::$app->request->post('brand'), Yii::$app->request->post('carModel'));

            return CatalogHelper::options($models);
        }

    }

}