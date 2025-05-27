<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\CreditCardRequestsSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="credit-card-requests-search">

  <?php $form = ActiveForm::begin([
    'action' => ['index'],
    'method' => 'get',
  ]); ?>

  <?= $form->field($model, 'id') ?>

  <?= $form->field($model, 'card_id') ?>

  <?= $form->field($model, 'state') ?>

  <?= $form->field($model, 'credit_limit') ?>

  <?= $form->field($model, 'description') ?>

  <?php // echo $form->field($model, 'meta') ?>

  <?php // echo $form->field($model, 'created_at') ?>

  <?php // echo $form->field($model, 'updated_at') ?>

  <div class="form-group">
    <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
    <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
  </div>

  <?php ActiveForm::end(); ?>

</div>