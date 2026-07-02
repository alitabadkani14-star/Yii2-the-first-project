<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $SubGroup */
/** @var yii\data\ActiveDataProvider $Categories */

?>
<section class="h-100 text-light">
<div class="container mt-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-white"><?=$SubGroup->Name?> Part</h1>
        <p class="text-muted"> Pertinent articles of this part : <?= Html::encode( count($SubGroup->articles))  ?></p>
        <hr class="w-25 mx-auto">
    </div>

    <h3 class="mb-4"><i class="bi bi-star-fill"></i>Articles Of This Part </h3>
    <div class="row">
        <?php if (!empty($SubGroup->articles)): ?>
        <?php foreach ($SubGroup->articles as $Sub): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0 hover-shadow ">
                    <?php if ($Sub->Picture): ?>
                    <?= \yii\helpers\Html::img('@web/uploads/' . $Sub->Picture, [
                        'alt' => 'Article Image',
                        'style' => 'width: 100%; height: auto;' ,
                        'class' => 'special-border mb-2 ml-2 float-end'
                    ]) ?>
                    <?php endif;?>
                    <div class=" card-body">
                        <h5 class="card-title fw-bold"><?= Html::encode($Sub->Title) ?></h5>
                        <p class="card-text text-secondary"><?= \yii\helpers\Html::encode(substr(($Sub->Body),0,24))?>..</p>
                    </div>
                    <div class="card-footer bg-transparent border-0">
                        <?= Html::a('To Article', ['First/inner', 'id' => $Sub->id], ['class' => ' w-40 btn btn-sm btn-primary']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php else: {?>
        <h1>This category has no article yet</h1>
        <?php } endif; ?>
    </div>
</div>
</section>
<section class="h-25">

</section>
