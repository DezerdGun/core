<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\RateLimiter */

$this->title = 'Update Rate Limiter: ' . $model->ID;
$this->params['breadcrumbs'][] = ['label' => 'Rate Limiters', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->ID, 'url' => ['view', 'ID' => $model->ID]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="rate-limiter-update">

  <?= $this->render('_form', [
    'model' => $model,
  ]) ?>

</div>