<?php

use app\models\Articles;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */


?>
<section class="h-100">
<div class="articles-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Create Articles'), ['createarticles'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'Title:ntext',
            'Body:ntext',
            'Author',
            'CreatedAt',
            //'UpdatedAt',
            //'Picture:ntext',
            //'CategoreId',
            //'Status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Articles $model, $key, $index, $column) {
                    return Url::toRoute(['articles/updatearticles', 'ID' => $model->ID]);
                 }
            ],
        ],
    ]); ?>


</div>
</section>
