<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Articles $model */
/** @var yii\widgets\ActiveForm $form */
/** @var yii\widgets\ActiveForm $User */

?>

<div class="articles-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'Title')->textInput(['rows' => 6]) ?>

    <?= $form->field($model, 'Body')->textarea(['rows' => 6]) ?>


    <?= $form->field($model, 'Picture')->fileInput()->label('Picture') ?>

    <?= $form->field($model, 'CategoryID')->dropDownList(
        \app\models\Categories::getOnlyMainCategories(),
        ['prompt' => 'Choice a SubGroup']
    )->label('Category') ?>

    <?= $form->field($model, 'Status')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
