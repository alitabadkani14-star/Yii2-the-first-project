<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "categories".
 *
 * @property int $ID
 * @property string $Name
 * @property int|null $ParentID
 * @property string $CreatedAt
 * @property string|null $UpdatedAt
 *
 * @property Articles[] $articles
 * @property Categories[] $categories
 * @property Categories $parent
 */
class Categories extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'categories';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ParentID', 'UpdatedAt'], 'default', 'value' => null],
            [['Name'], 'required'],
            [['ParentID'], 'integer'],
            [['CreatedAt', 'UpdatedAt'], 'safe'],
            [['Name'], 'string', 'max' => 80],
            [['ParentID'], 'exist', 'skipOnError' => true, 'targetClass' => Categories::class, 'targetAttribute' => ['ParentID' => 'ID']],
            ['ParentID', 'validateParent'],
        ];
    }
    public function validateParent($attribute, $params)
    {
        if ($this->ParentID == $this->ID && $this->ID !== null) {
            $this->addError($attribute, 'SubGroup can not be category');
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
            'ParentID' => Yii::t('app', 'Parent ID'),
            'CreatedAt' => Yii::t('app', 'Created At'),
            'UpdatedAt' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * Gets query for [[Articles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getArticles()
    {
        return $this->hasMany(Articles::class, ['CategoryId' => 'ID']);
    }
    public static function getCategoriesList()
    {
        $parents = self::find()->where(['IS', 'ParentID', null])->all();
        $list = ['' => 'General Categories'];

        foreach ($parents as $parent) {
            $list[$parent->ID] = $parent->Name;
            foreach ($parent->categories as $child) {
                $list[$child->ID] = '--- ' . $child->Name;
            }
        }
        return $list;
    }
    public static function getOnlyMainCategories()
    {
        $list = ['' => ''];
        $mainCategories = self::find()->where(['NOT', ['ParentID' => null]])->all();
        foreach ($mainCategories as $cat) {
            $list[$cat->ID] = $cat->Name;
        }
        return $list;
    }
    /**
     * Gets query for [[Categories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategories()
    {
        return $this->hasMany(Categories::class, ['ParentID' => 'ID']);
    }

    /**
     * Gets query for [[Parent]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        return $this->hasOne(Categories::class, ['ID' => 'ParentID']);
    }
    public static function getSafeParentList($currentId = null)
    {
        $parentIdsWithChildren = self::find()
            ->select('ParentID')
            ->where(['not', ['ParentID' => null]])
            ->distinct()
            ->column();

        $query = self::find()
            ->where(['not in', 'ID', $parentIdsWithChildren]);


        if ($currentId) {
            $query->andWhere(['not', ['ID' => $currentId]]);
        }

        $list = $query->select(['ID', 'Name'])->asArray()->all();

        $items = ['' => 'Choice kind'];
        foreach ($list as $item) {
            $items[$item['ID']] = $item['Name'];
        }
        return $items;
    }
    public function hasDependencies()
    {

        if (\app\models\Categories::find()->where(['ParentID' => $this->ID])->exists()) {
            return true;
        }


        return false;
    }
}
