<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\CreditCardRequests */

$this->title = 'Create Credit Card Requests';
$this->params['breadcrumbs'][] = ['label' => 'Credit Card Requests', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="credit-card-requests-create">

  <h1><?= Html::encode($this->title) ?></h1>

  <?= $this->render('_form', [
    'model' => $model,
  ]) ?>

</div>