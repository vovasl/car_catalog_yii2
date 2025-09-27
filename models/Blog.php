<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "blog".
 *
 * @property int $id
 * @property string $created_at
 * @property string $title_en
 * @property string $title_es
 * @property string $slug
 * @property string|null $main_pic
 * @property string|null $pic
 * @property string $content_en
 * @property string $content_es
 * @property int|null $home
 */
class Blog extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'blog';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['created_at'], 'safe'],
            [['title_en', 'title_es', 'slug', 'content_en', 'content_es'], 'required'],
            [['content_en', 'content_es'], 'string'],
            [['home'], 'integer'],
            [['title_en', 'title_es', 'slug', 'main_pic', 'pic'], 'string', 'max' => 255],
            [['slug'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('content', 'ID'),
            'created_at' => Yii::t('content', 'Created'),
            'title_en' => Yii::t('content', 'Title'),
            'title_es' => Yii::t('content', 'Title'),
            'slug' => Yii::t('content', 'Slug'),
            'main_pic' => Yii::t('content', 'Main Pic'),
            'pic' => Yii::t('content', 'Pic'),
            'content_en' => Yii::t('content', 'Content'),
            'content_es' => Yii::t('content', 'Content'),
            'home' => Yii::t('content', 'On Home page'),
        ];
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        $field = 'title_' . Yii::$app->language;
        return $this->{$field};
    }

    /**
     * @param int $length
     * @param string $separator
     * @return string
     */
    public function getDescription(int $length = 300, string $separator = '.'): string
    {
        $text = strip_tags($this->content);

        if(strlen($text) <= $length) return $text;

        $lastDot = strrpos(substr($text, 0, $length), $separator);
        $text = substr($text, 0, $lastDot);

        return $text;
    }

    /**
     * @return string
     */
    public function getContent(): string
    {
        $field = 'content_' . Yii::$app->language;
        return $this->{$field};
    }

    /**
     * @return string
     */
    public function getDate(): string
    {
        return date('d.m.y', strtotime($this->created_at));
    }

    /**
     * @return ActiveRecord[]
     */
    public static function getHome($limit = 4): array
    {
        return self::find()
            ->where(['home' => 1])
            ->limit($limit)
            ->all()
        ;
    }

    /**
     * @param int $current
     * @param int $limit
     * @return array|ActiveRecord[]
     */
    public static function getNew(int $current = 0, int $limit = 4): array
    {
        return self::find()
            ->where(['!=', 'id', $current])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit)
            ->all()
        ;
    }
}
