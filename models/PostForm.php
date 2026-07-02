<?php
namespace app\models;
use yii\base\Model;

class PostForm extends Model{
    public $Title;
    public $CreatedAt;
    public $Author;
    public $Body;
    function  Rules(){
        return[
            [['Title','Author','CreatedAt'],'required'],
            ['CreatedAt','integer']
        ];
    }
}
