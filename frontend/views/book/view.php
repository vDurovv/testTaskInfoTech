<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Book $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($model->coverUrl): ?>
        <p><?= Html::img($model->coverUrl, ['alt' => $model->title, 'style' => 'max-width:200px']) ?></p>
    <?php endif; ?>

    <p><strong>Год:</strong> <?= Html::encode($model->year) ?></p>
    <?php if ($model->isbn): ?>
        <p><strong>ISBN:</strong> <?= Html::encode($model->isbn) ?></p>
    <?php endif; ?>
    <p><strong>Авторы:</strong>
        <?php
        $authors = [];
        foreach ($model->authors as $a) {
            $authors[] = Html::a(Html::encode($a->name), ['/author/view', 'id' => $a->id]);
        }
        echo implode(', ', $authors) ?: '—';
        ?>
    </p>
    <?php if ($model->description): ?>
        <p><strong>Описание:</strong><br><?= nl2br(Html::encode($model->description)) ?></p>
    <?php endif; ?>

    <?php if (Yii::$app->user->can('manageCatalog')): ?>
        <p>
            <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], ['class' => 'btn btn-danger', 'data-method' => 'post', 'data-confirm' => 'Удалить книгу?']) ?>
        </p>
    <?php endif; ?>
</div>
