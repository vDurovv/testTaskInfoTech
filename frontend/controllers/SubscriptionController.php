<?php

namespace frontend\controllers;

use Yii;
use common\models\Subscription;
use common\repositories\AuthorRepository;
use common\repositories\SubscriptionRepository;
use yii\web\Controller;

/**
 * Подписка гостя на новинки автора (телефон для SMS).
 */
class SubscriptionController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    ['allow' => true, 'actions' => ['create'], 'roles' => ['?']],
                ],
            ],
        ];
    }

    /**
     * Оформить подписку (гость: автор + телефон).
     */
    public function actionCreate()
    {
        $model = new Subscription();
        $authorsRepo = new AuthorRepository();
        $subsRepo = new SubscriptionRepository();

        if ($model->load(Yii::$app->request->post()) && $subsRepo->save($model)) {
            Yii::$app->session->setFlash('success', 'Подписка оформлена. Уведомления о новых книгах автора будут приходить на указанный номер.');
            return $this->redirect(['/book/index']);
        }
        $authors = $authorsRepo->findAllOrdered();
        return $this->render('create', ['model' => $model, 'authors' => $authors]);
    }
}
