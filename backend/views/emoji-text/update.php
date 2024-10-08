<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\EmojiText */

$this->title = 'Update Emoji Text: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Emoji Texts', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="emoji-text-update">

  <h1><?= Html::encode($this->title) ?></h1>

  <?= $this->render('_form', [
    'model' => $model,
    'detectedEmojis' => $detectedEmojis,
  ]) ?>

</div>