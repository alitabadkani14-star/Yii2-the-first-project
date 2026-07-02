<?php
namespace app\controllers;
use _PHPStan_c161e9ff7\Nette\DI\ServiceCreationException;
use app\models\Categories;
use app\models\Comments;
use app\models\LoginForm;
use app\models\User;
use app\models\Users;
use http\Exception\BadUrlException;
use PHP_CodeSniffer\Reports\Json;
use PhpParser\Error;
use PHPUnit\Framework\AssertionFailedError;
use PHPUnit\Framework\ErrorLogNotWritableException;
use Yii;
use app\models\Posts;
use yii\base\Security;
use yii\db\Exception;
use yii\mail\MailerInterface;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\ServerErrorHttpException;
use yii\data\ActiveDataProvider;
use app\models\Articles;
use yii\web\Controller;
use app\models\SignupForm;
use app\models\ContactForm;
class TheFirstController extends \yii\web\Controller{
    public $layout = 'MyLayout';
    private $PicW;
    public function __construct(
        $id,
        $module,
        private readonly MailerInterface $mailer,
        private readonly Security $security,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }
    public function actionProfile(){
        if(Yii::$app->user->isGuest){
            return $this->redirect(['First/login']);
        }
        $CurrentUser = Yii::$app->user->identity;
        $CurrentUser->refresh();
        $Users = new ActiveDataProvider([
            'query' => Users::find(),
        ]);
        $Categories = new ActiveDataProvider([
            'query' => Categories::find(),
        ]);
        $dataProvider = new ActiveDataProvider([
            'query' => Articles::find()->where(['Author' => Yii::$app->user->id]),
        ]);
        return $this->render('Profile', [
            'dataProvider' => $dataProvider,'User' => $CurrentUser,'Categories' => $Categories
            , 'Users' => $Users
        ]);
}
    public function actionInner($id){
        $CurrentUser = null;
        $SendC = new Comments();
        if(Yii::$app->user->isGuest){
            return $this->redirect(['First/login']);
        }
        $CurrentUser = Yii::$app->user->identity;
        $CurrentUser->refresh();
        $Article = Articles::find()
            ->with('comments','users','categories')
            ->where(['id' =>$id])->one();
        return $this->render('Inner', ['Article'=>$Article,'User'=>$CurrentUser,'SendC'=>$SendC ]);
    }
    public function actionHome(){
        return $this->render('Home');
    }
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Articles::find(),]);
            /*
            'pagination' => [
                'pageSize' => 50
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ]
            ],
            */
//        file_put_contents(Yii::getAlias('@app/Upload').'/yText.txt', "text alias yii2 \n");
        return $this->render('index',[
            'dataProvider' => $dataProvider,
        ]);
    }
    public function actionAbout(){
        return $this->render('About');
    }

    public function actionContact(){
        $model = new ContactForm();

        $contact = $model->load($this->request->post()) && $model->contact(
                $this->mailer,
                Yii::$app->params['adminEmail'],
                Yii::$app->params['senderEmail'],
                Yii::$app->params['senderName'],
        );

        if ($contact) {
            Yii::$app->session->setFlash(
                'success',
                'Thank you for contacting us. We will respond to you as soon as possible.',
            );
        }
            return $this->render('Contact',['model'=> $model]);
    }
    public function actionNew()
    {
        $Model = new Posts;
if($Model->load( Yii::$app->request->post())&& $Model->validate())
{
    $Model->Save();
    return $this->render('_Show',['Model'=>$Model]);
}
else{
    return $this->render('_Form',['Model'=> $Model]);
}

    }

    public function beforeAction($action)
    {
        $this->PicW = Yii::$app->params['pic-size']['W']+50;

        return parent::beforeAction($action);
    }
    public function actionRequest(){
        $request = Yii::$app->request->headers;
        echo '<pre>';
//
        if($request->has('user-agent')){
            print_r($request->get('host'));
        }
        else{
        print_r($request->get('cookie'));}
    }
    public function actionLogin(){
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }


        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->render('Home');
        }

        $model->Password = '';

        return $this->render('Login', ['model' => $model]);

    }
    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->redirect(['First/home']);
    }
    public function actionRegister(){
        $model = new SignupForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->signup()) {

            Yii::$app->session->setFlash('success', 'Register successfully');
            return $this->redirect(['First/home']);
                }
            else {
                var_dump($model->errors);
                die();
            }
        }

        return $this->render('Register', [
            'model' => $model,
        ]);
    }
    public function actionArticles(){
        $dataProvider = new ActiveDataProvider([
            'query' => Articles::find(),
        ]);
        return $this->render('articles/index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCategories($id = null){
        $Categories = null;
        $allCategories = null;
        if ($id !== null) {
            $Categories = Categories::find()
                ->with('parent')
                ->where(['id' => $id])->one();
        }
        else{
            $allCategories = \app\models\Categories::find()->all();
        }
        return $this->render('Categories', ['Categories'=>$Categories ,'allCategories' => $allCategories ]);

    }
 public function actionSubgroup($id){
     $SubGroup = Categories::find()
         ->where(['id' =>$id])
         ->with('categories','parent')->one();
     return $this->render('Subgroup', ['SubGroup'=>$SubGroup]);
 }
    public function actionCreatecategory()
    {
        $model = new Categories();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['First/profile', 'id' => $model->ID]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('categories/create', [
            'model' => $model,
        ]);
    }
    public function actionUpdatecategory($id)
    {
        $model = $this->findCatModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['First/home', 'id' => $model->ID]);
        }

        return $this->render('categories/update', [
            'model' => $model,
        ]);
    }
    public function actionViewcategory($id)
    {
        return $this->render('categories/view', [
            'model' => $this->findCatModel($id),
        ]);
    }
    public function actionDeletecategory($id)
    {
        $model = $this->findCatModel($id);

    if ($model && $model->hasDependencies()) {
        Yii::$app->session->setFlash('error', 'Undeletable');
        return $this->redirect(['profile']);
    }
        $hasChildren = Categories::find()->where(['ParentID' => $id])->exists();

        if ($hasChildren) {

            Yii::$app->session->setFlash('error', 'Not Allowed');
            return $this->redirect(['profile']);
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Deleted');
        return $this->redirect(['profile']);
    }
 public function actionCreatearticle()
{
    $model = new Articles();
    if(Yii::$app->user->isGuest){
        return $this->redirect(['First/login']);
    }

    if ($model->load(Yii::$app->request->post())) {
        $imageFile = \yii\web\UploadedFile::getInstance($model, 'Picture');
        if ($imageFile) {
            $model->uploadImage($imageFile);
        }
        if ($model->save()) {
            return $this->redirect(['First/home', 'id' => $model->id]);
        }
    }

    return $this->render('articles/create', [
        'model' => $model,
    ]);
}
    public function actionViewarticle($id)
    {
        return $this->render('articles/view', [
            'model' => $this->findModel($id),
        ]);
    }
    public function actionUpdatearticle($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load(Yii::$app->request->post())) {

            $imageFile = \yii\web\UploadedFile::getInstance($model, 'Picture');

            if ($imageFile) {


                $model->uploadImage($imageFile);
            }

            if ($model->save()) {
                return $this->redirect(['First/home', 'id' => $model->id]);
            }
        }

        return $this->render('articles/update', [
            'model' => $model,
        ]);
    }
    public function actionDeletearticle($id)
    {
        $model = $this->findModel($id);

        if ($model && $model->hasDependencies()) {
            Yii::$app->session->setFlash('error', 'Undeletable');
            return $this->redirect(['profile']);
        }
        return $this->redirect(['profile']);
    }
    public function actionUpdateuser($id)
    {

        if (!Yii::$app->user->can('Header')) {
            throw new \yii\web\ForbiddenHttpException('No Access');
        }

        $auth = Yii::$app->authManager;
        $model = Users::findOne($id);
        if (!$model) {
            throw new \yii\web\NotFoundHttpException('User not found');
        }

        $userRoles = $auth->getRolesByUser($id);
        if (isset($userRoles['Header'])) {
            Yii::$app->session->setFlash('error', 'You can not edit header of the site');
            return $this->redirect(['First/home']);
        }

        if ($model->load(Yii::$app->request->post())) {
            $newRoleName = $model->Role;


            $role = $auth->getRole($newRoleName);
            if (!$role) {
                throw new \yii\web\BadRequestHttpException('Invalid Role');
            }

            $auth->revokeAll($id);
            $auth->assign($role, $id);

            $model->Role = $newRoleName;
            $model->save(false);

            Yii::$app->session->setFlash('success', 'Ok');
            return $this->redirect(['First/home']);
        }

        return $this->render('users/update', [
            'model' => $model,
        ]);
    }
    public function actionViewuser($id)
    {
        return $this->render('user/view', [
            'model' => $this->findUseModel($id),
        ]);
    }
    public function actionDeleteuser($id)
    {
        $user = $this->findUseModel($id);

        if (!Yii::$app->user->can('manageUsers')) {
            throw new \yii\web\ForbiddenHttpException('You hava no right to access.');
        }
        if ($user->Role === 'Head') {
            Yii::$app->session->setFlash('error', 'You can not delete head of this site!');
            return $this->redirect(['home']);
        }
        else if ($user && $user->hasDependencies()) {
            Yii::$app->session->setFlash('error', 'Undeletable');
            return $this->redirect(['profile']);
        }
        else if ($user && $user->hasComments()) {
            Yii::$app->session->setFlash('error', 'Undeletable');
            return $this->redirect(['profile']);
        }

        $user->delete();
        Yii::$app->session->setFlash('success', 'Deleted');
        return $this->redirect(['profile']);
    }
    protected function findModel($id)
    {
        if (($model = Articles::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
    protected function findCatModel($id)
    {
        if (($model = Categories::findOne(['ID' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
    protected function findUseModel($id)
    {
        if (($model = Users::findOne(['ID' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
    public function actionAddcomment($article_id)
    {
        $model = new \app\models\Comments();

        if (Yii::$app->user->isGuest) {
            return $this->redirect(['First/login']);
        }

        if ($model->load(Yii::$app->request->post())) {

            $model->UserID = Yii::$app->user->id;
            $model->ArticleID = $article_id;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Your comment have been send');
            } else {

                Yii::$app->session->setFlash('error', 'Try Again');
            }
        }


        return $this->redirect(['First/inner', 'id' => $article_id]);
    }
    public function actionInitrbac()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();
        $userRole = $auth->createRole('User');
        $userRole->description = 'User';
        $auth->add($userRole);

        $authorRole = $auth->createRole('Author');
        $authorRole->description = 'Author';
        $auth->add($authorRole);

        $adminRole = $auth->createRole('Admin');
        $adminRole->description = 'Admin';
        $auth->add($adminRole);

        $headRole = $auth->createRole('Header');
        $headRole->description = 'Head';
        $auth->add($headRole);

        echo "RBAC roles created successfully.";
    }
}

