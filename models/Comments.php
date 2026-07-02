<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "comments".
 *
 * @property int $ID
 * @property string $Comment
 * @property int $UserID
 * @property int $ArticleID
 * @property string $SendDate
 * @property string|null $EditedAt
 * @property int $Status
 *
 * @property Articles $article
 * @property Users $user
 */
class Comments extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'comments';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['EditedAt'], 'default', 'value' => null],
            [['Status'], 'default', 'value' => 1],
            [['Comment', 'UserID', 'ArticleID'], 'required'],
            [['Comment', 'EditedAt'], 'string'],
            [['UserID', 'ArticleID', 'Status'], 'integer'],
            [['SendDate'], 'safe'],
            [['UserID'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['UserID' => 'ID']],
            [['ArticleID'], 'exist', 'skipOnError' => true, 'targetClass' => Articles::class, 'targetAttribute' => ['ArticleID' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'ID' => Yii::t('app', 'ID'),
            'Comment' => Yii::t('app', 'Comment'),
            'UserID' => Yii::t('app', 'User ID'),
            'ArticleID' => Yii::t('app', 'Article ID'),
            'SendDate' => Yii::t('app', 'Send Date'),
            'EditedAt' => Yii::t('app', 'Edited At'),
            'Status' => Yii::t('app', 'Status'),
        ];
    }

    /**
     * Gets query for [[Article]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getArticle()
    {
        return $this->hasOne(Articles::class, ['id' => 'ArticleID']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['ID' => 'UserID']);
    }

}
