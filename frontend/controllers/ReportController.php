<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\db\Query;

/**
 * Отчёт: ТОП 10 авторов по количеству книг за год. Доступен всем.
 */
class ReportController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['?', '@']],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $year = (int) (Yii::$app->request->get('year') ?: date('Y'));
        $rows = (new Query())
            ->select(['a.id', 'a.name', 'COUNT(b.id) as books_count'])
            ->from(['a' => '{{%authors}}'])
            ->innerJoin(['ba' => '{{%book_author}}'], 'ba.author_id = a.id')
            ->innerJoin(['b' => '{{%books}}'], 'b.id = ba.book_id AND b.year = :year', [':year' => $year])
            ->groupBy(['a.id', 'a.name'])
            ->orderBy(['books_count' => SORT_DESC])
            ->limit(10)
            ->all();
        return $this->render('index', ['year' => $year, 'rows' => $rows]);
    }
}
