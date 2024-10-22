<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\RateLimiter */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="rate-limiter-form">

  <?php $form = ActiveForm::begin(); ?>

  <?= $form->field($model, 'CLASS')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'METHOD')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'TOTAL_REQUESTS')->textInput() ?>

  <?= $form->field($model, 'MAX_REQUEST')->textInput() ?>

  <?= $form->field($model, 'EXPIRE_TTL')->textInput() ?>

  <?= $form->field($model, 'CREATED_AT')->textInput() ?>

  <?= $form->field($model, 'UPDATED_AT')->textInput() ?>

  <?= $form->field($model, 'DELETED_AT')->textInput() ?>

  <div class="form-group">
    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
  </div>

  <?php ActiveForm::end(); ?>

</div>