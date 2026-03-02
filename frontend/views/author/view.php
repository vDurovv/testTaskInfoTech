<?php
use yii\helpers\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\Author $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Книги автора:</p>
    <?= GridView::widget([
        'dataProvider' => new \yii\data\ActiveDataProvider([
            'query' => $model->getBooks(),
            'pagination' => ['pageSize' => 10],
        ]),
        'columns' => [
            'id',
            'title',
            'year',
            [
                'class' => 'yii\grid\ActionColumn',
                'controller' => 'book',
                'template' => '{view}',
            ],
        ],
    ]) ?>

    <?php if (Yii::$app->user->can('manageCatalog')): ?>
        <p>
            <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], ['class' => 'btn btn-danger', 'data-method' => 'post', 'data-confirm' => 'Удалить автора?']) ?>
        </p>
    <?php endif; ?>
</div>
