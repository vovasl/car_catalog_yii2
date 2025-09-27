<?php

namespace app\widgets;


use Exception;
use Yii;
use yii\base\InvalidConfigException;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\helpers\ArrayHelper;

class Menu extends Nav
{

    CONST HOME_ROUTE = 'site/index';

    /**
     * Renders the widget.
     * @return string
     * @throws InvalidConfigException|\Throwable
     */
    public function run(): string
    {
        //BootstrapAsset::register($this->getView());

        return $this->renderItems();
    }

        /**
     * Renders widget items.
     * @return string
     * @throws InvalidConfigException|\Throwable
     */
    public function renderItems(): string
    {
        $items = [];
        $disableContainer = ArrayHelper::getValue($this->options, 'disableContainer', false);
        $disableClass = ArrayHelper::getValue($this->options, 'disableClass', false);
        foreach ($this->items as $item) {
            if (isset($item['visible']) && !$item['visible']) {
                continue;
            }
            $items[] = $this->renderItem($item);
        }

        if($disableClass) {
            $this->options['class'] = '';
        }

        unset($this->options['disableContainer']);
        unset($this->options['disableClass']);

        return $disableContainer ? implode("\n", $items) : Html::tag('ul', implode("\n", $items), $this->options);
    }

    /**
     * Renders a widget's item.
     * @param string|array $item the item to render.
     * @return string the rendering result.
     * @throws InvalidConfigException
     * @throws \Throwable
     */
    public function renderItem($item): string
    {
        if (is_string($item)) {
            return $item;
        }
        if (!isset($item['label'])) {
            throw new InvalidConfigException("The 'label' option is required.");
        }
        $encodeLabel = $item['encode'] ?? $this->encodeLabels;
        $label = $encodeLabel ? Html::encode($item['label']) : $item['label'];
        $options = ArrayHelper::getValue($item, 'options', []);
        $items = ArrayHelper::getValue($item, 'items');
        $url = ArrayHelper::getValue($item, 'url', '#');
        $linkOptions = ArrayHelper::getValue($item, 'linkOptions', []);
        $disabled = ArrayHelper::getValue($item, 'disabled', false);
        $active = $this->isItemActive($item);

        if (empty($items)) {
            $items = '';
            //Html::addCssClass($options, ['widget' => 'nav-item']);
            //Html::addCssClass($linkOptions, ['widget' => 'nav-link']);
        } else {
            $linkOptions['data']['bs-toggle'] = 'dropdown';
            $linkOptions['role'] = 'button';
            $linkOptions['aria']['expanded'] = 'false';
            Html::addCssClass($options, ['widget' => 'dropdown nav-item']);
            Html::addCssClass($linkOptions, ['widget' => 'dropdown-toggle nav-link']);
            if (is_array($items)) {
                $items = $this->isChildActive($items, $active);
                $items = $this->renderDropdown($items, $item);
            }
        }

        if ($disabled) {
            ArrayHelper::setValue($linkOptions, 'tabindex', '-1');
            ArrayHelper::setValue($linkOptions, 'aria.disabled', 'true');
            Html::addCssClass($linkOptions, ['disable' => 'disabled']);
        } elseif ($this->activateItems && $active) {
            Html::addCssClass($options, ['activate' => 'active']);
        }

        return Html::tag('li', Html::a($label, $url, $linkOptions) . $items, $options);
    }

    /**
     * @param array $item
     * @return bool
     * @throws Exception
     */
    protected function isItemActive(array $item): bool
    {
        if (!$this->activateItems) {
            return false;
        }
        if (isset($item['active'])) {
            return ArrayHelper::getValue($item, 'active', false);
        }
        if (isset($item['url']) && is_array($item['url']) && isset($item['url'][0])) {
            $route = $item['url'][0];
            if ($route[0] !== '/' && Yii::$app->controller) {
                $route = Yii::$app->controller->module->getUniqueId() . '/' . $route;
            }

            /** home page */
            if($route == Yii::$app->homeUrl && $this->route == self::HOME_ROUTE) {
                return true;
            }

            if (ltrim($route, '/') !== $this->route) {
                return false;
            }
            unset($item['url']['#']);
            if (count($item['url']) > 1) {
                $params = $item['url'];
                unset($params[0]);
                foreach ($params as $name => $value) {
                    if ($value !== null && (!isset($this->params[$name]) || $this->params[$name] != $value)) {
                        return false;
                    }
                }
            }
            return true;
        }

        return false;
    }

}