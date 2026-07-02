<?php

namespace app\models;

use Cassandra\Date;
use Yii;

/**
 * This is the model class for table "info".
 *
 * @property int $ID
 * @property string $Name
 * @property string $Last-Name
 * @property string $Country
 * @property string $Email
 * @property string $Job
 * @property string $Address
 * @property int $PhoneNumber
 * @property string|null $BirthDay
 */
class Info extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'info';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['BirthDay'], 'default', 'value' => null],
            [['Name', 'LastName', 'Country', 'Email', 'Job', 'Address', 'PhoneNumber'], 'required'],
            [['Name', 'LastName', 'Country', 'Email', 'Address'], 'string'],
            [['PhoneNumber'], 'integer'],
            [['BirthDay'], 'safe'],
            [['Job'], 'string', 'max' => 80],
            [['BirthDay'],'string','max' => 4],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'ID' => Yii::t('app', 'ID'),
            'Name' => Yii::t('app', 'Name'),
            'LastName' => Yii::t('app', 'Last Name'),
            'Country' => Yii::t('app', 'Country'),
            'Email' => Yii::t('app', 'Email'),
            'Job' => Yii::t('app', 'Job'),
            'Address' => Yii::t('app', 'Address'),
            'PhoneNumber' => Yii::t('app', 'Phone Number'),
            'BirthDay' => Yii::t('app', 'Birth Day'),
        ];
    }

}
