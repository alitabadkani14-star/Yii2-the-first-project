<?php

namespace app\models;

use Codeception\Step\Comment;
use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "Articles".
 *
 * @property int $id
 * @property string $Title
 * @property string $Body
 * @property int $Author
 * @property string|null $CreatedAt
 * @property string|null $UpdatedAt
 * @property string|null $Picture
 * @property int $CategoryID
 * @property int $Status
 *  * @param UploadedFile $file
 * @return bool
 */
class Articles extends \yii\db\ActiveRecord
{
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'CreatedAt',
                'updatedAtAttribute' => 'UpdatedAt',
                'value' => new \yii\db\Expression('NOW()'), // یا فرمت مناسب دیگر
            ],
            // اگر برای تاریخ تولد هم بخواهی، باید جداگانه مدیریت شود
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Articles';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['UpdatedAt', 'Picture'], 'default', 'value' => null],
            [['Status'], 'default', 'value' => 1],
            [['Title', 'Body','CategoryID'], 'required'],
            [['Title', 'Body', 'Picture'], 'string'],
            [['CreatedAt', 'UpdatedAt'], 'safe'],
            [['CategoryID', 'Status','Author'], 'integer'],
            ['CategoryID', 'validateMainCategory'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'Title' => Yii::t('app', 'Title'),
            'Body' => Yii::t('app', 'Body'),
            'Author' => Yii::t('app', 'Author'),
            'CreatedAt' => Yii::t('app', 'Created At'),
            'UpdatedAt' => Yii::t('app', 'Updated At'),
            'Picture' => Yii::t('app', 'Picture'),
            'CategoryID' => Yii::t('app', 'Category ID'),
            'Status' => Yii::t('app', 'Status'),
        ];
    }

    public function beforeSave($insert)
    {

        if (parent::beforeSave($insert)) {

            if ($insert) {


                if ($this->isNewRecord) {
                    $this->Author = Yii::$app->user->id;
                }
            }
            return true;
        }
        return false;
    }
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (auth()->check()) {
                $model->id = auth()->id();
            }
        });
    }
    public function uploadImage($file)
    {
        if ($file) {
            $fileName = time() . '_' . $file->name;
            $directory = Yii::getAlias('@webroot/uploads/');
            if (!is_dir($directory)) {
                mkdir($directory, 0777, true);
            }

            $filePath = $directory . $fileName;

            if ($file->saveAs($filePath)) {
                $this->Picture = $fileName;
                return true;
            }
        }
        return false;
    }
    public function validateMainCategory($attribute, $params)
    {
        $category = \app\models\Categories::findOne($this->$attribute);

        if ($category && $category->ParentID === null) {
            $this->addError($attribute, 'You can not put an article in General Categories ');
        }
    }
 public function  getComments(){
        return $this->hasMany(\app\models\Comments::class, ['ArticleID' => 'id' ]);
 }
    public function  getUsers(){
        return $this->hasOne(\app\models\Users::class, ['ID' => 'Author' ]);
    }
    public function  getCategories(){
        return $this->hasOne(\app\models\Categories::class, ['ID' => 'CategoryID' ]);
    }
    public function hasDependencies()
    {

        if (\app\models\Comments::find()->where(['ArticleID' => $this->id])->exists()) {
            return true;
        }


        return false;
    }
}
