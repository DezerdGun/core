<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\TietoActionCodes */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tieto-action-codes-form">

  <?php $form = ActiveForm::begin(); ?>

  <?= $form->field($model, 'code')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'short')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'full')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'stop_usage')->textInput() ?>

  <?= $form->field($model, 'status_usage')->textInput() ?>

  <?= $form->field($model, 'translation_key')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'transaction_status')->textInput() ?>

  <?= $form->field($model, 'created_at')->textInput() ?>

  <?= $form->field($model, 'updated_at')->textInput() ?>

  <?= $form->field($model, 'deleted_at')->textInput() ?>

  <div class="form-group">
    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
  </div>

  <?php ActiveForm::end(); ?>

</div>