<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\TietoActionCodes */

$this->title = 'Добавить';
$this->params['breadcrumbs'][] = ['label' => 'Коды действий Tieto', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tieto-action-codes-create">

  <?= $this->render('_form', [
    'model' => $model,
  ]) ?>

</div>