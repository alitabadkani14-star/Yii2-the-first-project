<?php
namespace app\models;
use Yii;
use yii\base\Model;
use app\models\Users;
use yii\widgets\ActiveForm;


class SignupForm extends Model
{
    public $Name;
    public $Number;
    public $Country;
    public $BirthDay;
    public $Email;
    public $Password;
    public $PasswordConfirm;
    public $AuthKey;

    public function rules()
    {
        return [
            [['Name', 'Number', 'Country', 'Email', 'BirthDay', 'Password'], 'required'],
            [['Country','Password', 'AuthKey','Email'], 'string'],
            [['JoinDate'], 'safe'],
            [['Name'], 'string', 'max' => 80],
            [['Number'], 'string', 'max' => 12,'min' => 12],
            ['BirthDay', 'date', 'format' => 'php:Y-m-d'],
            [['Password'],'string','min' => 6],
            [['Email'], 'unique' , 'targetClass' => '\app\models\Users','targetAttribute' => 'Email','message' => 'This Email already taken'],
        ];
    }

    public function signup()
    {
        if (!$this->validate()) {
            return null;
        }

        $User = new \app\models\Users();
        $User->Name = $this->Name;
        $User->Country = $this->Country;
        $User->Number = $this->Number;
        $User->Email = $this->Email;
        $User->BirthDay = $this->BirthDay;
        $User->setPassword($this->Password);
        $User->generateAuthKey();

        if ($User->save()) {
            return $User;
        } else {

            var_dump($User->errors);
            die('Error');
        }
    }
}
