<?php
namespace app\models;
use yii\db\ActiveRecord;
class Posts extends ActiveRecord{
    public static function tableName()
    {
        return 'auth_posts';
    }
    function  Rules(){
        return[
            [['Title','Body','Author','CreatedAt'],'required'],
            ['CreatedAt','integer']
        ];
    }
}
