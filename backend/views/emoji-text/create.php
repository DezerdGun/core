<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\EmojiText */

$this->title = 'Create Emoji Text';
$this->params['breadcrumbs'][] = ['label' => 'Emoji Texts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="emoji-text-create">

  <h1><?= Html::encode($this->title) ?></h1>

  <?= $this->render('_form', [
    'model' => $model,
  ]) ?>

</div>