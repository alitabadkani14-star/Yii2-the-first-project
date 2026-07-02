<?php declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \app\models\Comments $model */
/** @var yii\data\ActiveDataProvider $User */
/** @var yii\data\ActiveDataProvider $SendC */
/** @var yii\data\ActiveDataProvider $Article*/
use yii\helpers\Html;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use app\assets\AppAsset;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\widgets\ActiveForm;
?>
<div class="comment-box bg-light-green text-dark rounded-4 shadow-sm">
    <?php $form = ActiveForm::begin([
        'action' => ['First/addcomment', 'article_id' => $Article->id],
        'id' => 'comment-form'
    ]); ?>
    <div class="comment-header">
        <div class="user-info">
            <span class="username p-5 text-light"><?=$User->Name?></span>
        </div>
    </div>
    <div class="p-4 comment-content">
        <?= $form->field($SendC, 'Comment')->textarea([
            'rows' => 3,
            'placeholder' => 'Help us with sharing your view..',
            'class' => ' form-control border-0 bg-transparent '
        ])->label(false) ?>
    </div>
    <div class="p-md-3  ">
        <button type="reset" class="btn btn-outline-danger br reply">Clear</button>
        <button type="submit" class="btn btn-outline-primary">Send</button>
    </div>
    <?php $form = ActiveForm::end(); ?>
</div>
<h1 class="p-3 OldEnglish"> Comments </h1>
<?php if (empty($comments)): ?>
    <p class="p-5">No Comments yet</p>
<?php else: ?>
<?php foreach ($comments as $comment): ?>
<div class=" bg-dark-star p-3 p-md-4 rounded-4 shadow-sm mb-5">
    <div class="d-flex align-items-start gap-3 text-white">
        <div class="comment-avatar">
            <span><?= \yii\helpers\Html::encode(strtoupper(substr(($comment->user->Name),0,1)))?></span>
        </div>

        <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap">
                <div>
                    <h6 class="mb-0 comment-name"><?= \yii\helpers\Html::encode($comment->user->Name)?></h6>
                    <small class="comment-time"> <?= \yii\helpers\Html::encode($comment->SendDate)?></small>
                </div>
                <span class="comment-badge"><?= \yii\helpers\Html::encode($comment->user->Role)?></span>
            </div>

            <p class="comment-text mb-2">
                <?= \yii\helpers\Html::encode($comment->Comment)?>
            </p>

            <div class="d-flex align-items-center gap-3 comment-actions">
                <a href="#" class="comment-action">پاسخ</a>
                <a href="#" class="comment-action">پسندیدم</a>
            </div>
        </div>
    </div>
</div>
    <?php endforeach; ?>
<?php endif; ?>
