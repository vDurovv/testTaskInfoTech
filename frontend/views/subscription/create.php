<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Subscription $model */
/** @var common\models\Author[] $authors */

$this->title = 'Подписка на новинки автора';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="subscription-create">
    <h1><?= Html::encode($this->title) ?></h1>
    <p>Укажите автора и номер телефона. Мы отправим SMS при появлении новых книг этого автора.</p>

    <?php $form = ActiveForm::begin() ?>
    <?= $form->field($model, 'author_id')->dropDownList(
        \yii\helpers\ArrayHelper::map($authors, 'id', 'name'),
        ['prompt' => 'Выберите автора']
    ) ?>
    <?= $form->field($model, 'phone')->textInput(['placeholder' => '79001234567']) ?>
    <div class="form-group">
        <?= Html::submitButton('Подписаться', ['class' => 'btn btn-success']) ?>
    </div>
    <?php ActiveForm::end() ?>
</div>
