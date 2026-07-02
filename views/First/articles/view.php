<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Articles $model */

?>
<div class="articles-view">


    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['First/updatearticle', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['First/deletearticle', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'Title:ntext',
            'Body:ntext',
            'Author',
            'CreatedAt',
            'UpdatedAt',
            'Picture:ntext',
            'CategoreId',
            'Status',
        ],
    ]) ?>

</div>
