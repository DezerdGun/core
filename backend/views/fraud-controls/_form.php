<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\FraudControls */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="fraud-controls-form">

  <?php $form = ActiveForm::begin(); ?>

  <?= $form->field($model, 'route')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'session_availability')->checkbox() ?>

  <?= $form->field($model, 'score')->textInput() ?>

  <?= $form->field($model, 'alerts')->textarea(['rows' => 6]) ?>

  <?= $form->field($model, 'status')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'stop_message')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'stop_code')->textInput() ?>

  <?= $form->field($model, 'created_at')->textInput() ?>

  <?= $form->field($model, 'updated_at')->textInput() ?>

  <?= $form->field($model, 'white_list')->textarea(['rows' => 6]) ?>

    <div class="form-group">
      <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

  <?php ActiveForm::end(); ?>

</div>