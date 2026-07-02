<?php
use app\models\Articles;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use app\models\Comments;
/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $Article */
/** @var yii\data\ActiveDataProvider $User */
/** @var yii\data\ActiveDataProvider $SendC */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PHP tutorial</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
</head>
<body>
<?php if($Article == null){ ?>
    <section class="h-100">
        <h1 class="p-5">Post not found</h1></section> <?php }
else { ?>
<section id="app">

    <section class="container my-5">
        <section class="row">
            <section class="col-md-12 ">

                <h1><?= \yii\helpers\Html::encode($Article->Title)?></h1>
                <h5 class="d-flex justify-content-between align-items-center">
                    <spun><a class="" href="?r=First%2Fcategories&id=<?=$Article->categories->ParentID?>"><?= \yii\helpers\Html::encode($Article->categories->parent->Name)?></a>»<a class="" href="?r=First%2Fsubgroup&id=<?=$Article->categories->ID?>"><?= \yii\helpers\Html::encode($Article->categories->Name)?></a></spun>
                    <span class="date-time"><?= \yii\helpers\Html::encode($Article->CreatedAt)?></span>
                </h5>

                <article class="bg-article p-3"><?php if ($Article->Picture): ?>
                        <?= \yii\helpers\Html::img('@web/uploads/' . $Article->Picture, [
                            'alt' => 'Article Image',
                            'style' => 'width: 600px; height: auto;' ,
                            'class' => 'special-border mb-2 ml-2 float-end'
                        ]) ?>
                    <?php else: ?>
                        <img class="float-end mb-2 ml-2 special-border" src="../../../banner-1-600x450.jpg" alt="">
                    <?php endif; ?><?= \yii\helpers\Html::encode($Article->Body)?></article>

                <h5><a href=""><?= \yii\helpers\Html::encode($Article->users->Name)?></a></h5>
                <section class="clearfix"></section>
                <?= $this->render('../layouts/CommentLayout', ['comments' => $Article->comments,'User' =>$User,'SendC' =>$SendC,'Article'=>$Article]) ?>
            </section>

        </section>


</section>
<?php } ?>
</html>
