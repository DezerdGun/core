<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\search\UserApplicationsApprovedOrConfirmedSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="user-applications-approved-or-confirmed-search">

  <?php $form = ActiveForm::begin([
    'action' => ['index'],
    'method' => 'get',
  ]); ?>

  <?= $form->field($model, 'id') ?>

  <?= $form->field($model, 'type') ?>

  <?= $form->field($model, 'text') ?>

  <?= $form->field($model, 'state') ?>

  <?= $form->field($model, 'user_id') ?>

  <?php  echo $form->field($model, 'customer') ?>

  <?php  echo $form->field($model, 'branch') ?>

  <?php  echo $form->field($model, 'operator_login') ?>

  <?php  echo $form->field($model, 'branch_id') ?>

  <?php  echo $form->field($model, 'abs_app_id') ?>

  <?php  echo $form->field($model, 'create_at') ?>

  <?php  echo $form->field($model, 'accept_at') ?>

  <?php  echo $form->field($model, 'update_at') ?>

  <?php  echo $form->field($model, 'custom_design') ?>

  <?php  echo $form->field($model, 'product_id') ?>

  <?php  echo $form->field($model, 'target_mfo') ?>

  <div class="form-group">
    <?= Html::submitButton('Поиске', ['class' => 'btn btn-primary']) ?>
    <?= Html::resetButton('Отменить', ['class' => 'btn btn-outline-secondary']) ?>
  </div>

  <?php ActiveForm::end(); ?>

</div>