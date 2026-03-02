<?php

namespace frontend\controllers;

use Yii;
use common\models\Book;
use common\repositories\AuthorRepository;
use common\repositories\BookRepository;
use common\repositories\SubscriptionRepository;
use common\services\CatalogService;
use common\services\SmsService;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class BookController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['post']],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['?', '@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => ['@'],
                        'matchCallback' => function () {
                            return Yii::$app->user->can('manageCatalog');
                        },
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $books = new BookRepository();
        $dataProvider = $books->getListDataProvider();

        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    public function actionView($id)
    {
        $books = new BookRepository();
        $model = $books->findById((int)$id);
        if ($model === null) {
            throw new NotFoundHttpException('Книга не найдена.');
        }

        return $this->render('view', ['model' => $model]);
    }

    public function actionCreate()
    {
        $model = new Book();
        $authorsRepo = new AuthorRepository();

        if ($model->load(Yii::$app->request->post())) {
            $coverFile = UploadedFile::getInstance($model, 'coverFile');
            $catalog = $this->createCatalogService();

            if ($catalog->createBook($model, $coverFile)) {
                Yii::$app->session->setFlash('success', 'Книга добавлена.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'authors' => $authorsRepo->findAllOrdered(),
        ]);
    }

    public function actionUpdate($id)
    {
        $booksRepo = new BookRepository();
        $authorsRepo = new AuthorRepository();
        $model = $booksRepo->findById((int)$id);
        if ($model === null) {
            throw new NotFoundHttpException('Книга не найдена.');
        }

        if ($model->load(Yii::$app->request->post())) {
            $coverFile = UploadedFile::getInstance($model, 'coverFile');
            $catalog = $this->createCatalogService();

            if ($catalog->updateBook($model, $coverFile)) {
                Yii::$app->session->setFlash('success', 'Изменения сохранены.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'authors' => $authorsRepo->findAllOrdered(),
        ]);
    }

    public function actionDelete($id)
    {
        $books = new BookRepository();
        $model = $books->findById((int)$id);
        if ($model === null) {
            throw new NotFoundHttpException('Книга не найдена.');
        }

        $books->delete($model);
        Yii::$app->session->setFlash('success', 'Книга удалена.');
        return $this->redirect(['index']);
    }

    private function createCatalogService(): CatalogService
    {
        $books = new BookRepository();
        $authors = new AuthorRepository();
        $subs = new SubscriptionRepository();
        /** @var SmsService $sms */
        $sms = Yii::$app->get('smsService');

        return new CatalogService($books, $authors, $subs, $sms);
    }
}
