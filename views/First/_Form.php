<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
?>
<?php
$form = ActiveForm::begin(); ?>

<?= $form->field($Model,'Title');?>
<?= $form->field($Model,'Author');?>
<?= $form->field($Model,'Body');?>
<?= $form->field($Model,'CreatedAt');?>

<?= html::submitButton('submit');?>
<?php
ActiveForm::end();
?>
