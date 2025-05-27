<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\EmojisList */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="emojis-list-form">

  <?php $form = ActiveForm::begin(); ?>

  <?= $form->field($model, 'chars')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'group')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'number')->textInput() ?>

  <?= $form->field($model, 'code')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'shortname')->textInput(['maxlength' => true]) ?>

  <div class="form-group">
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
  </div>

  <?php ActiveForm::end(); ?>

</div>