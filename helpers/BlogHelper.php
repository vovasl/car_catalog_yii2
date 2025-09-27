<?php


namespace app\helpers;


use app\models\Blog;
use yii\db\ActiveRecord;

class BlogHelper
{

    /**
     * @return array|ActiveRecord[]
     */
    public static function top(): array
    {
        $limit = 3;
        return Blog::find()
            ->where([
                'top' => 1
            ])
            ->orderBy(['id' => SORT_DESC])
            ->limit($limit)
            ->all()
        ;
    }

}