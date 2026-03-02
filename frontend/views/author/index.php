<?php
use yii\helpers\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Авторы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            'name',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}' . (Yii::$app->user->can('manageCatalog') ? ' {update} {delete}' : ''),
                'urlCreator' => function ($action, $model) {
                    return ['/author/' . $action, 'id' => $model->id];
                },
            ],
        ],
    ]) ?>
</div>
