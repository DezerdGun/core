<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\search\SearchFraudControls */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="fraud-controls-search">

  <?php $form = ActiveForm::begin([
    'action' => ['index'],
    'method' => 'get',
  ]); ?>

  <?= $form->field($model, 'id') ?>

  <?= $form->field($model, 'route') ?>

  <?= $form->field($model, 'session_availability')->checkbox() ?>

  <?= $form->field($model, 'score') ?>

  <?= $form->field($model, 'alerts') ?>

  <?php // echo $form->field($model, 'status') ?>

  <?php // echo $form->field($model, 'stop_message') ?>

  <?php // echo $form->field($model, 'stop_code') ?>

  <?php // echo $form->field($model, 'created_at') ?>

  <?php // echo $form->field($model, 'updated_at') ?>

  <?php // echo $form->field($model, 'white_list') ?>

    <div class="form-group">
      <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
      <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

  <?php ActiveForm::end(); ?>

</div>