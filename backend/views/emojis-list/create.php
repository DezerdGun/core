<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\EmojisList */

$this->title = 'Create Emojis List';
$this->params['breadcrumbs'][] = ['label' => 'Emojis Lists', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="emojis-list-create">

  <h1><?= Html::encode($this->title) ?></h1>

  <?= $this->render('_form', [
    'model' => $model,
  ]) ?>

</div>