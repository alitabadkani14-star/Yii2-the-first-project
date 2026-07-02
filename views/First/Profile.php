<?php
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;
use app\models\Articles;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use app\models\Categories;
use yii\web\View;
use app\models\Users;


/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var yii\data\ActiveDataProvider $User */
/** @var yii\data\ActiveDataProvider $Categories */
/** @var yii\data\ActiveDataProvider $Users */


?>
<section class="w-95 m-auto">
     <?php if ((Yii::$app->user->can('Author'))){?>
        <div class="categories-index w-85 float-end text-light ">
            <h1>Index of articles</h1>

        <p>
            <?= Html::a(Yii::t('app', 'Create Article'), ['createarticle'], ['class' => 'btn btn-success']) ?>
        </p>


        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                'id',
                'Title:ntext',
                'Body:ntext',
                'Author',
                'CreatedAt',
                //'UpdatedAt',
                //'Picture:ntext',
                //'CategoreId',
                //'Status',
                [
                    'class' => ActionColumn::className(),
                    'template' => '{view} {update} {delete}',
                    'urlCreator' => function ($action, Articles $model, $key, $index, $column) {

                        if ($action === 'view') {
                            return Url::toRoute(['First/viewarticle', 'id' => $model->id]);
                        } elseif ($action === 'update') {
                            return Url::toRoute(['First/updatearticle', 'id' => $model->id]);
                        } elseif ($action === 'delete') {
                            return Url::toRoute(['First/deletearticle', 'id' => $model->id]);
                        }
                    }
                ],
            ],
        ]); ?>
            </div>
 <?php }
     else if ((Yii::$app->user->can('Admin'))){?>
        <?php
        /** @var yii\web\View $this */
        /** @var yii\data\ActiveDataProvider $dataProvider */
        ?>
        <div class="categories-index w-75 float-end text-light ">

            <h1><?= Html::encode($this->title) ?></h1>

            <p>
                <?= Html::a(Yii::t('app', 'Create Category'), ['First/createcategory'], ['class' => 'btn btn-success']) ?>
            </p>


            <?= GridView::widget([
                'dataProvider' => $Categories,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    'ID',
                    'Name',
                    'ParentID',
                    'CreatedAt',
                    'UpdatedAt',
                    [
                        'class' => ActionColumn::className(),
                        'urlCreator' => function ($action, $model, $key, $index, $column) {
                            if ($action === 'view') {
                                return Url::toRoute(['First/viewcategory', 'id' => $model->ID]);
                            } elseif ($action === 'update') {
                                return Url::toRoute(['First/updatecategory', 'id' => $model->ID]);
                            } elseif ($action === 'delete') {
                                return Url::toRoute(['First/deletecategory', 'id' => $model->ID]);
                            }
                        }
                    ],
                ],
            ]); ?>


        </div>
<?php }
    else if ((Yii::$app->user->can('Header'))){?>
        <?php
        /** @var yii\web\View $this */
        /** @var yii\data\ActiveDataProvider $dataProvider */
        ?>
        <div class="user-select-all w-75 float-end text-light ">


            <p>
            </p>


            <?= GridView::widget([
                'dataProvider' => $Users,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    'ID',
                    'Name',
                    'Number',
                    'Country:ntext',
                    'Email:ntext',
                    //'JoinDate',
                    //'BirthDay',
                    //'Role',
                    //'AuthKey:ntext',
                    //'PasswordHash',
                    [
                        'class' => ActionColumn::className(),
                        'urlCreator' => function ($action, $model, $key, $index, $column) {
                            if ($action === 'view') {
                                return Url::toRoute(['First/viewuser', 'id' => $model->ID]);
                            } elseif ($action === 'update') {
                                return Url::toRoute(['First/updateuser', 'id' => $model->ID]);
                            } elseif ($action === 'delete') {
                                return Url::toRoute(['First/deleteuser', 'id' => $model->ID]);
                            }
                        }
                    ],
                ],
            ]); ?>

    </div>
        <?php } else{ ?>
    <section class="h-100 text-light m-5">
        <h2 class="text-center p-2">Have any thing to say?</h2>
        <h1 class="border-primary  text-center p-2"><?= Html::a(
                'Join to authors column',
                '?r=First/contact',
                [
                    'class' => 'fw-bolder text-light-blue',
                ],
                ) ?></h1>
        <h4 class="text-center p-2">We would love to hear from you.</h4>
        <div class="articles-index">

            <?php } ?>
</section>
<section class="clearfix"></section>
    <div class="position-absolute top-15 text-light-blue">
        <span id="menu-togler" class="navbar-toggler-icon p-md-4 m-4" style="cursor: pointer;"></span>

        <div id="user-menu" class="navbar-collapse special-border m-4 w-100">
            <h1 class="nav-link p-md-2 m-4"><?=$User->Name?></h1>
            <h1 class="nav-link p-md-2 m-4"><?=$User->Email?></h1>
            <h1 class="nav-link p-md-2 m-4"><?=$User->Country?></h1>
            <h1 class="nav-link p-md-2 m-4"><?=$User->JoinDate?></h1>
            <h1 class="nav-link p-md-2 m-4">
                <?php
                $roles = Yii::$app->authManager->getRolesByUser($User->id);
                echo !empty($roles) ? implode(', ', array_keys($roles)) : 'NoRole';
                ?>
            </h1>
        </div>
    </div></section>
</section>
<section class="h-50">
</section>
