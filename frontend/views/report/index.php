<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var int $year */
/** @var array $rows */

$this->title = 'ТОП 10 авторов по количеству книг за год';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="report-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin(['method' => 'get', 'action' => ['/report/index']]) ?>
    <div class="row align-items-end">
        <div class="col-auto">
            <?= Html::label('Год', 'year') ?>
            <?= Html::input('number', 'year', $year, ['id' => 'year', 'min' => 1900, 'max' => 2100, 'class' => 'form-control']) ?>
        </div>
        <div class="col-auto">
            <?= Html::submitButton('Показать', ['class' => 'btn btn-primary']) ?>
        </div>
    </div>
    <?php ActiveForm::end() ?>

    <table class="table table-striped mt-4">
        <thead>
            <tr>
                <th>#</th>
                <th>Автор</th>
                <th>Количество книг</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= Html::a(Html::encode($row['name']), ['/author/view', 'id' => $row['id']]) ?></td>
                    <td><?= (int) $row['books_count'] ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($rows)): ?>
                <tr><td colspan="3">Нет данных за выбранный год.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
