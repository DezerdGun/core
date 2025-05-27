<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\search\SearchEmojisList */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="emojis-list-search">

  <?php $form = ActiveForm::begin([
    'action' => ['index'],
    'method' => 'get',
  ]); ?>

  <?= $form->field($model, 'id') ?>

  <?= $form->field($model, 'chars') ?>

  <?= $form->field($model, 'group') ?>

  <?= $form->field($model, 'number') ?>

  <?= $form->field($model, 'code') ?>

  <?php // echo $form->field($model, 'shortname') ?>

  <div class="form-group">
    <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
    <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
  </div>

  <?php ActiveForm::end(); ?>

</div>