<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var common\models\SignupForm $model */
use app\models\SignupForm;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PHP tutorial</title>
</head>

<body>
<section class="m-5">
<section id="app">

    <section class="bg-iranit d-flex justify-content-center align-items-center">
        <section style="width: 20rem;">
            <h1 class="bg-warning rounded-top px-2 mb-0 py-3 h5 text-dark">Register</h1>
            <?php $form = ActiveForm::begin([
                'id' => 'form-signup',
                'options' => ['class' => 'pt-3 pb-1 px-2 bg-light rounded-bottom'],
            ]); ?>

            <?= $form->field($model, 'Email', [
                'options' => ['class' => 'form-group']
            ])->textInput(['class' => 'form-control', 'placeholder' => 'email ...']) ?>
            <?= $form->field($model, 'Name', [
                'options' => ['class' => 'form-group']
            ])->textInput(['class' => 'form-control', 'placeholder' => 'username ...']) ?>
            <?= $form->field($model, 'Number', [
                'options' => ['class' => 'form-group']
            ])->textInput(['class' => 'form-control', 'placeholder' => 'phone ...']) ?>
            <?= $form->field($model, 'BirthDay')->input('date', [
                'class' => 'form-control',
                'autocomplete' => 'off'
            ])->label('Birthday');?>
            <?= $form->field($model, 'Country', [
                'options' => ['class' => 'form-group']
            ])->textInput(['class' => 'form-control', 'placeholder' => 'country ...']) ?>
            <?= $form->field($model, 'Password', [
                'options' => ['class' => 'form-group']
            ])->passwordInput(['class' => 'form-control', 'placeholder' => 'password ...']) ?>

            <section class="mt-4 mb-2 d-flex justify-content-between">
                <?= Html::submitButton('register', ['class' => 'btn btn-success btn-sm']) ?>
                <?= Html::a('login', ['site/login']) ?>
            </section>
            </form>
            <?php ActiveForm::end(); ?>
        </section>
    </section>

</section>
</section>
</body>

</html>
