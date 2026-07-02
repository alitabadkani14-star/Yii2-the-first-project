<?php
use yii\helpers\Html;
?>
<footer>
<nav class="navbar navbar-expand-lg bg-dark navbar-dark">
    <div class="container-fluid">
        <?= Html::a(
            'Contact',
            ['First/contact'],
            [
                'class' => 'navbar-brand text-white',
                'rel' => 'noopener',
                'target' => '_blank',
            ],
                ) ?>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <?= Html::a(
                        'Home',
                        ['/First'],
                        [
                            'class' => 'nav-link text-white',
                            'rel' => 'noopener',
                            'target' => '_blank',
                        ],
                ) ?>
                </li>
            </ul>
        </div>
    </div>
</nav>
</footer
