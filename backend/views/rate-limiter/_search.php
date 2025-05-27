<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\search\SearchRateLimiter */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="rate-limiter-search">

  <?php $form = ActiveForm::begin([
    'action' => ['index'],
    'method' => 'get',
  ]); ?>

  <?= $form->field($model, 'ID') ?>

  <?= $form->field($model, 'CLASS') ?>

  <?= $form->field($model, 'METHOD') ?>

  <?= $form->field($model, 'TOTAL_REQUESTS') ?>

  <?= $form->field($model, 'MAX_REQUEST') ?>

  <?php // echo $form->field($model, 'EXPIRE_TTL') ?>

  <?php // echo $form->field($model, 'CREATED_AT') ?>

  <?php // echo $form->field($model, 'UPDATED_AT') ?>

  <?php // echo $form->field($model, 'DELETED_AT') ?>

  <div class="form-group">
    <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
    <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
  </div>

  <?php ActiveForm::end(); ?>

</div>