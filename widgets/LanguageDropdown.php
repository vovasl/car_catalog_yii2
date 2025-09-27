<?php

namespace app\widgets;


use Yii;
use yii\base\InvalidConfigException;
use yii\bootstrap5\Widget;
use yii\bootstrap5\Html;

class LanguageDropdown extends Widget
{

    CONST LANGUAGE = 'en';

    CONST HOME_ROUTE = 'site/index';

    public array $items = [];

    private static array $_labels;

    private bool $_isError;

    /**
     * @throws InvalidConfigException
     */
    public function init()
    {
        $route = Yii::$app->controller->route;
        $params = \Yii::$app->request->get();
        $this->_isError = $route === Yii::$app->errorHandler->errorAction;

        array_unshift($params, '/' . $route);

        /** home page */
        $params = $route == self::HOME_ROUTE ? [Yii::$app->homeUrl] : $params;

        foreach (Yii::$app->urlManager->languages as $language) {

            $params['language'] = ($language != self::LANGUAGE) ? $language : '';
            $this->items[] = [
                'label' => self::label($language),
                'url' => $params,
            ];
        }
        parent::init();
    }

    /**
     * @return string
     */
    public function run(): string
    {
        /** Only show this widget if we're not on the error page */
        return $this->renderItems();
    }

    /**
     * @return string
     */
    protected function renderItems(): string
    {
        /** current */
        $lines[] = Html::tag('option', mb_strtoupper(Yii::$app->language), ['selected' => '', 'hidden' => '']);
        foreach ($this->items as $item) {
            $lines[] = Html::tag('option', $item['label'], ['value' => \yii\helpers\Url::to($item['url'])]);
        }

        return Html::tag('select', implode("\n", $lines), $this->options);
    }

    /**
     * @param $code
     * @return mixed|null
     */
    public static function label($code)
    {
        self::$_labels = [
            'en' => Yii::t('layout', 'EN'),
            'es' => Yii::t('layout', 'ES'),
        ];

        return self::$_labels[$code] ?? null;
    }
}