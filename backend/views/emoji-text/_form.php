<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\EmojiText */
/* @var $form yii\widgets\ActiveForm */

echo "<pre>"; print_r($detectedEmojis); exit();
?>

<div class="emoji-text-form">

  <?php $form = ActiveForm::begin(); ?>

  <?= $form->field($model, 'text')->textarea(['rows' => 6]) ?>

  <?= $form->field($model, 'detected_emojis')->textarea(['rows' => 6]) ?>

  <div class="form-group">
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
  </div>

  <?php ActiveForm::end(); ?>

</div>