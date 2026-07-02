<?php
use yii\helpers\Html;
?>

    <h1 class="p-5"> Home</h1>
    <div class="row m-5 justify-content-center">
        <div class="col-lg-5 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 hover-shadow">
                <img src="../../../basic/web/images/Join.jpg" class="card-img-top h-65" alt="...">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Join us</h5>
                    <p class="card-text text-secondary"> Become author </p>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <?= Html::a(
                        'To This Part »',
                        ['First/register'],
                        [
                            'class' => 'btn btn-primary bg-dark-star btn btn-lg fw-semibold px-4',
                            'rel' => 'noopener',
                            'target' => '_blank',
                        ],
                ) ?>
                </div>
            </div>
        </div>
    <div class="col-lg-5 col-lg-4 mb-4">
        <div class="card h-100 shadow-sm border-0 hover-shadow">
            <img src="../../../basic/web/images/CategoriesPoster.jpg" class="card-img-to h-65" alt="...">
            <div class="card-body">
                <h5 class="card-title fw-bold">Categories</h5>
                <p class="card-text text-secondary"> You lost nothing </p>
            </div>
            <div class="card-footer bg-transparent border-0">
                <?= Html::a(
                    'To This Part »',
                    ['First/categories'],
                    [
                        'class' => 'btn btn-primary bg-dark-star btn btn-lg fw-semibold px-4',
                        'rel' => 'noopener',
                        'target' => '_blank',
                    ],
                ) ?>
            </div>
        </div>
    </div>
        <div class="col-lg-5 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 hover-shadow">
                <img src="../../../basic/web/images/Khayyam.jpg" class="card-img-top h-65" alt="...">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Articles</h5>
                    <p class="card-text text-secondary"> New and universal </p>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <?= Html::a(
                        'To This Part»',
                        ['First/index'],
                        [
                            'class' => 'btn btn-primary bg-dark-star btn btn-lg fw-semibold px-4',
                            'rel' => 'noopener',
                            'target' => '_blank',
                        ],
                ) ?>
                </div>
            </div>
        </div>
    <div class="col-lg-5 col-lg-4 mb-4">
        <div class="card h-100 shadow-sm border-0 hover-shadow">
            <img src="../../../basic/web/images/Feedback.jpg" class="card-img-top h-65" alt="...">
            <div class="card-body">
                <h5 class="card-title fw-bold">Contact</h5>
                <p class="card-text text-secondary"> Give tour comment</p>
            </div>
            <div class="card-footer bg-transparent border-0">
                <?= Html::a(
                    'To This Part »',
                    ['First/contact'],
                    [
                        'class' => 'btn btn-primary bg-dark-star btn btn-lg fw-semibold px-4',
                        'rel' => 'noopener',
                        'target' => '_blank',
                    ],
                ) ?>
                </div>
            </div>
        </div>
    </div>

