<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\RateLimiter */

$this->title = 'Создать';
$this->params['breadcrumbs'][] = ['label' => 'Rate Limiters', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rate-limiter-create">

  <?= $this->render('_form', [
    'model' => $model,
  ]) ?>

</div>