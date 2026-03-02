<?php
use yii\helpers\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Каталог книг';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            'title',
            'year',
            [
                'attribute' => 'authors',
                'format' => 'raw',
                'value' => function ($model) {
                    $names = [];
                    foreach ($model->authors as $a) {
                        $names[] = Html::a(Html::encode($a->name), ['/author/view', 'id' => $a->id]);
                    }
                    return implode(', ', $names) ?: '—';
                },
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}' . (Yii::$app->user->can('manageCatalog') ? ' {update} {delete}' : ''),
                'urlCreator' => function ($action, $model) {
                    return ['/book/' . $action, 'id' => $model->id];
                },
            ],
        ],
    ]) ?>
</div>
