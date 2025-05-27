<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\CreditCardRequests */

$this->title = 'Update Credit Card Requests: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Credit Card Requests', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="credit-card-requests-update">

  <h1><?= Html::encode($this->title) ?></h1>

  <?= $this->render('_form', [
    'model' => $model,
  ]) ?>

</div>