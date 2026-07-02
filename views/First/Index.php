<?php
use Codeception\Module\Yii2;
use app\models\Articles;
use yii\helpers\Html;
/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
$Articles = $dataProvider->getModels();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>News</title>
</head>
<body>
<section class="h-100">
<section id="app">
    <section class="container my-5">
        <!-- Example row of columns -->
        <section class="row">
            <?php
            foreach ($Articles as $Article){?>
                <section class="col-md-4">
                    <section class="mb-2 overflow-hidden"><img class="img-fluid" src="" alt=""></section>
                    <h2 class="h5 text-truncate"><?= \yii\helpers\Html::encode($Article->Title)?></h2>
                    <p><?= \yii\helpers\Html::encode(substr(($Article->Body),0,24))?>..</p>
                    <p> <?= Html::a(
                                'To Article »',
                                ['First/inner','id'=> $Article->id],
                                [
                                    'class' => 'btn btn-primary bg-dark-star btn btn-lg fw-semibold px-4',
                                    'rel' => 'noopener',
                                    'target' => '_blank',
                                ],
                ) ?></a></p>
                </section>
           <?php } if($Articles == null){?>
            <section class="col-md-4"> <h1 class="p-5">We have no articles yet</h1>  </section> <?php }?>

        </section>
    </section>
</section>
</section>
</body>
</html>
