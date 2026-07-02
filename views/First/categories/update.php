<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Categories $model */


?>
<div class="categories-update p-2 text-light">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('DontTouchId', [
        'model' => $model,
    ]) ?>

</div>
