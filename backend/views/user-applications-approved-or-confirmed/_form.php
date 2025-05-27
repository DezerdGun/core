<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\UserApplicationsApprovedOrConfirmed */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="user-applications-approved-or-confirmed-form">

  <?php $form = ActiveForm::begin(); ?>

  <?= $form->field($model, 'type')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'text')->textarea(['rows' => 6]) ?>

  <?= $form->field($model, 'state')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'user_id')->textInput() ?>

  <?= $form->field($model, 'customer')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'branch')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'operator_login')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'branch_id')->textInput() ?>

  <?= $form->field($model, 'abs_app_id')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'create_at')->textInput() ?>

  <?= $form->field($model, 'accept_at')->textInput() ?>

  <?= $form->field($model, 'update_at')->textInput() ?>

  <?= $form->field($model, 'custom_design')->textInput() ?>

  <?= $form->field($model, 'product_id')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'target_mfo')->textInput(['maxlength' => true]) ?>

  <div class="form-group">
    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
  </div>

  <?php ActiveForm::end(); ?>

</div>