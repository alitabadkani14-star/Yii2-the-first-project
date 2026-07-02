<?php

namespace app\models;
use DateTime;
use Yii;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "users".
 *
 * @property int $ID
 * @property string $Name
 * @property string $Number
 * @property string $Country
 * @property string $Email
 * @property string $JoinDate
 * @property string $BirthDay
// * @property string $Password
 * * @property string $PasswordHash
 * @property string $Role
 *  * @property string $AuthKey
 *
 * @property Articles[] $articles
 * @property Comments[] $comments
 */
class Users extends \yii\db\ActiveRecord implements IdentityInterface
{

    public function setPassword($Password)
    {

        $this->PasswordHash = Yii::$app->getSecurity()->generatePasswordHash($Password);
    }
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['Name', 'Number','Country', 'Email', 'BirthDay', 'PasswordHash'], 'required'],
            [['Country', 'Email','PasswordHash','AuthKey',], 'string'],
            [['JoinDate'], 'safe'],
            [['Name'], 'string', 'max' => 80],
            [['Number'], 'string', 'max' => 12],
            [['Role'], 'string', 'max' => 14],
//            ['BirthDay', 'date', 'format' => 'php:Y-m-d'],
            ['Email', 'unique'],
        ];
    }

    public function afterFind()
    {
        parent::afterFind();
        if ($this->BirthDay && is_string($this->BirthDay)) {
            $this->BirthDay = new \DateTime($this->BirthDay);
        }
    }
    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        if ($this->BirthDay instanceof \DateTime) {
            $this->BirthDay = $this->BirthDay->format('Y-m-d');
        }
        return true;
    }
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ($insert) {
            $auth = Yii::$app->authManager;
            $userRole = $auth->getRole('user');
            if ($userRole) {
                $auth->assign($userRole, $this->ID);
            }
        }
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'ID' => Yii::t('app', 'ID'),
            'Name' => Yii::t('app', 'Name'),
            'Number' => Yii::t('app', 'Number'),
            'Country' => Yii::t('app', 'Country'),
            'Email' => Yii::t('app', 'Email'),
            'JoinDate' => Yii::t('app', 'Join Date'),
            'BirthDay' => Yii::t('app', 'Birth Day'),
            'Password' => Yii::t('app', 'Password'),
            'PasswordHash' => Yii::t('app', 'PasswordHash'),
            'Role' => Yii::t('app', 'Role'),
            'AuthKey' => Yii::t('app', 'AuthKey'),
        ];
    }

    public static function findIdentity($ID)
    {

        return static::findOne(['ID' => $ID]);
    }
    public static function findByEmail($Email): static|null
    {
        return static::findOne(['Email' => $Email]);
    }
    public function getId()
    {
        return $this->ID;
    }
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['ID' => 1]); // یا return null;
    }
    public function generateAuthKey()
    {
        $this->AuthKey = Yii::$app->security->generateRandomString();
    }
    public function validateAuthKey($authKey)
    {
        return $this->AuthKey=== $authKey;
    }
    /**
     * Gets query for [[Articles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuthKey()
    {
        return $this->AuthKey;
    }
    public function getArticles()
    {
        return $this->hasMany(Articles::class, ['Author' => 'ID']);
    }

    /**
     * Gets query for [[Comments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getComments()
    {
        return $this->hasMany(Comments::class, ['UserID' => 'ID']);
    }
    public function hasDependencies()
    {

        if (\app\models\Articles::find()->where(['Author' => $this->id])->exists()) {
            return true;
        }


        return false;
    }
    public function hasComments()
    {

        if (\app\models\Comments::find()->where(['UserID' => $this->id])->exists()) {
            return true;
        }


        return false;
    }

}
