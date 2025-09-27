<?php

namespace app\controllers;


use app\models\Car;
use app\models\ContactForm;
use Yii;
use yii\web\Controller;

class SiteController extends Controller
{

    /**
     * Displays homepage.
     * @return string
     */
    public function actionIndex(): string
    {
        $vin = Yii::$app->request->get('searchvin');
        $data = [];
        if(isset($vin)) {

            /** redirect to home page */
            if(empty($vin)) $this->redirect([Yii::$app->homeUrl]);

            $model = Car::find()
                ->active()
                ->where(['vehicle_vin' => $vin])
                ->one()
            ;

            $view = 'search';
            $data['vin'] = $vin;
            $data['model'] = $model;
        }
        else {
            $view = 'index';
        }
        return $this->render($view, $data);
    }

    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('success', Yii::t('content', 'The message has been sent'));
            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model
        ]);
    }

    /**
     * @return string
     */
    public function actionTerms(): string
    {
        return $this->render('terms');
    }

    /**
     * @return string
     */
    public function actionPrivacy(): string
    {
        return $this->render('privacy');
    }

    /**
     * @return string
     */
    public function actionError(): string
    {
        return $this->render('error');
    }

}
