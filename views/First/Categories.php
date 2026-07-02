<?php
use yii\helpers\Html;
/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $Categories */
/** @var yii\data\ActiveDataProvider $allCategories */
?>
<section class="h-100">
<div class="container mt-5">

    <?php if ($allCategories){ ?>
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-light-blue">All Categories</h1>
            <hr class="w-25 mx-auto">
        </div>
        <div class="row">
        <?php
        if(!empty($allCategories)) foreach ($allCategories as $Category): ?>
        <?php if($Category->ParentID === null): ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 hover-shadow ">
                <img src="" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title fw-bold"><?= Html::encode($Category->Name) ?></h5>
                    <p class="card-text text-secondary"><?= \yii\helpers\StringHelper::truncate($Category->Name, 100) ?></p>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <?= Html::a('SubGroups', ['First/categories', 'id' => $Category->ID], ['class' => 'btn btn-sm btn-primary w-40']) ?>
                </div>
            </div>
        </div>
            <?php endif;?>
        <?php endforeach; ?>
        </div>
    <?php }
    else { ?>
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-light"><?= Html::encode($Categories->Name) ?></h1>
        <p class="text-muted"><?= Html::encode( count($Categories->categories))  ?> SubGroups </p>
        <hr class="w-25 mx-auto">
    </div>

    <h3 class="mb-4"><i class="bi bi-star-fill"></i>SubGroups</h3>
    <div class="row">

        <?php
        if(!empty($Categories->categories)) foreach ($Categories->categories as $Category): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0 hover-shadow">
                    <img src="" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title fw-bold"><?= Html::encode($Category->Name) ?></h5>
                        <p class="card-text text-secondary"><?= \yii\helpers\StringHelper::truncate($Category->Name, 100) ?></p>
                    </div>
                    <div class="card-footer bg-transparent border-0">
                        <?= Html::a('Articles of this category', ['First/subgroup', 'id' => $Category->ID], ['class' => 'btn btn-sm btn-primary']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php } ?>

</div>
</section>
