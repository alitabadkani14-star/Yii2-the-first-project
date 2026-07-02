<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;


$this->params['meta_description'] = 'Log in to access your Yii2 application account.';
$this->params['meta_keywords'] = 'yii, yii2, login, sign in, authentication';
$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;
$labelOptions = ['class' => 'form-label fw-semibold small'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PHP tutorial</title>
</head>

<body>
<section class="h-100 m-5">
<section id="app">

    <section class="bg-iranit d-flex justify-content-center align-items-center">
        <section style="width: 20rem;">
            <h1 class="bg-warning rounded-top px-2 mb-0 py-3 h5 text-dark">The First</h1>

            <section class="bg-light my-0 px-2"></section>
            <?php $form = ActiveForm::begin([
                'id' => 'form-login',
                'options' => ['class' => 'pt-3 pb-1 px-2 bg-light rounded-bottom'],
            ]); ?>
                <?= $form->field($model, 'Email', [
                    'options' => ['class' => 'mb-0'],
                    'template' => sprintf($htmlIcon, '&#128100;'),
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => 'Email',
                        'autofocus' => true,
                    ],
                ])->textInput()->label('Your Username', $labelOptions) ?>
                <?= $form->field($model, 'Password', [
                    'options' => ['class' => 'form-group']
                ])->passwordInput(['class' => 'form-control', 'placeholder' => 'password ...']) ?>
                <section class="mt-4 mb-2 d-flex justify-content-between">
                    <input type="submit" class="btn btn-success btn-sm" value="login">
                    <?= Html::a(
                            'Register',
                            ['First/register'],
                            [
                                'class' => ' btn-smbtn btn-light btn-lg ',
                                'rel' => 'noopener',
                                'target' => '_blank',
                            ],
                ) ?>
                </section>

            <?php ActiveForm::end(); ?>
        </section>
    </section>

</section>
</section>
</body>

</html>
