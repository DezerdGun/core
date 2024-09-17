<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\TietoActionCodes */

$this->title = 'Изменить коды операций Tieto ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Коды операций Tieto', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tieto-action-codes-update">

  <h1><?= Html::encode($this->title) ?></h1>

  <?= $this->render('_form', [
    'model' => $model,
  ]) ?>

</div>