<?php declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;
$items = [
    [
        'label' => 'Home',
        'url' => ['/First/home'],
    ],
    [
        'label' => 'News',
        'url' => ['/First/index'],
    ],
    [
        'label' => 'About',
        'url' => ['/First/about'],
    ],
    [
        'label' => 'Contact',
        'url' => ['/First/contact'],
    ],
    [
        'label' => 'Login',
        'url' => ['/First/login'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label' => 'Logout (' . Html::encode(Yii::$app->user->identity?->Name ?? '') . ')',
        'url' => ['/First/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class' => 'nav-link logout',
        ],
        'visible' => !Yii::$app->user->isGuest,
    ],
];
?>
<?php NavBar::begin(
    [
        'brandLabel' => 'MyProfile',
        'brandUrl' => ['/First/profile'],
        'options' => ['class' => 'navbar navbar-expand-lg navbar-dark bg-dark-star w-100']
    ],
) ?>
<?= Nav::widget(
    [
        'options' => ['class' => 'nav-link navbar-nav me-auto'],
        'encodeLabels' => false,
        'items' => $items,
    ],
    ) ?>
<?= Html::button(
    '&#127769;',
    [
        'id' => 'theme-toggle',
        'class' => 'btn btn-link nav-link fs-5',
        'aria-label' => 'Switch to dark mode',
    ],
    ) ?>

<?php NavBar::end() ?>
