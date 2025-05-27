<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\TietoActionCodesSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tieto-action-codes-search">

  <?php $form = ActiveForm::begin([
    'action' => ['index'],
    'method' => 'get',
  ]); ?>

  <?= $form->field($model, 'id') ?>

  <?= $form->field($model, 'code') ?>

  <?= $form->field($model, 'short') ?>

  <?= $form->field($model, 'full') ?>

  <?= $form->field($model, 'stop_usage') ?>

  <?php // echo $form->field($model, 'status_usage') ?>

  <?php // echo $form->field($model, 'translation_key') ?>

  <?php // echo $form->field($model, 'transaction_status') ?>

  <?php // echo $form->field($model, 'created_at') ?>

  <?php // echo $form->field($model, 'updated_at') ?>

  <?php // echo $form->field($model, 'deleted_at') ?>

  <div class="form-group">
    <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
    <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
  </div>

  <?php ActiveForm::end(); ?>

</div>