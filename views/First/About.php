<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

?>
<section class=" h-100">
<div class="site-about d-flex align-items-center justify-content-center text-center">
    <div class="site-about-content mx-auto">
        <h1 class="display-6 fw-semibold mb-3">The First</h1>

        <p class="text-white mb-4">
            We do every thing you think to do mate!
            <?php if (YII_DEBUG): ?>
                <code class="text-dark d-block mt-2"><?= __FILE__ ?></code>
            <?php endif; ?>
        </p>
        <p class="text-white mb-4">
            You either may join us with:
            <?php if (YII_DEBUG): ?>
                <code class="text-dark d-block mt-2"><?= __DIR__ ?></code>
            <?php endif; ?>
        </p>

        <?= Html::a(
            'Go to Homepage',
            ['First/home'],
            ['class' => 'btn btn-outline-success btn-lg'],
        ) ?>
    </div>
</div>
</section>
