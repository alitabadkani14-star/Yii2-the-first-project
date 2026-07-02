<?php

declare(strict_types=1);

namespace app\models;

use Yii;
use yii\base\Model;
use yii\base\Security;
use app\models\Users;



//  @property-read User|null $user

class LoginForm extends Model
{
    public string $Email = '';
    public string $Password = '';
    public bool $RememberMe = true;
    private Users|null $_User = null;
    private bool $_UserLoaded = false;
    public function __construct($config = [])
    {
        parent::__construct($config);
    }

    /**
     * @return array the validation rules.
     */
    public function rules(): array
    {
        return [
            [['Email', 'Password'], 'required'],
            // rememberMe must be a boolean value
            ['RememberMe', 'boolean'],
            // password is validated by validatePassword()
            ['Password', 'validatePassword'],
        ];
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword( $attribute, array|null $params): void
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user || !Yii::$app->security->validatePassword($this->Password, $user->PasswordHash)) {
                $this->addError($attribute, 'Incorrect username or password.');
            }
        }
    }

    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function login(): bool
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUser(), $this->RememberMe ? 3600 * 24 * 30 : 0);
        }

        return false;
    }

    /**
     * Finds user by [[username]]
     *
     * @return User|null
     */
    public function getUser(): Users|null
    {
        if (!$this->_UserLoaded) {
            $this->_User = Users::findByEmail($this->Email);
            $this->_UserLoaded = true;
        }

        return $this->_User;
    }
}
