<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Book $model */
/** @var common\models\Author[] $authors */

$this->title = 'Добавить книгу';
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]) ?>
    <?= $form->field($model, 'title')->textInput() ?>
    <?= $form->field($model, 'year')->input('number', ['min' => 1000, 'max' => 2100]) ?>
    <?= $form->field($model, 'description')->textarea() ?>
    <?= $form->field($model, 'isbn')->textInput() ?>
    <?= $form->field($model, 'coverFile')->fileInput() ?>
    <?= $form->field($model, 'authorIds')->checkboxList(
        \yii\helpers\ArrayHelper::map($authors, 'id', 'name'),
        ['separator' => '<br>']
    ) ?>
    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>
    <?php ActiveForm::end() ?>
</div>
