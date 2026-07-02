<?php
use yii\helpers\Html;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use app\assets\AppAsset;
AppAsset::register($this);
$this->beginPage();
?>
<!doctype html>
<html lang="<?= Yii::$app->language ?>"class="h-100" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <?php Html::csrfMetaTags(); ?>
    <?= Html::encode($this->title) ?>
    <?php $this->head() ?>
</head>
<body class="<?= Yii::$app->session->get('theme', 'bg-iranit') ?> h-100">
<?php $this->beginBody() ?>
<?= $this->render('Header') ?>
<?= $content ?>
<?= $this->render('Footer') ?>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
