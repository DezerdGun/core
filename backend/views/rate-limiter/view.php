<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\RateLimiter */

$this->title = $model->ID;
$this->params['breadcrumbs'][] = ['label' => 'Rate Limiters', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="rate-limiter-view">
  <p>
    <?= Html::a('Update', ['update', 'ID' => $model->ID], ['class' => 'btn btn-primary']) ?>
    <?= Html::a('Delete', ['delete', 'ID' => $model->ID], [
      'class' => 'btn btn-danger',
      'data' => [
        'confirm' => 'Are you sure you want to delete this item?',
        'method' => 'post',
      ],
    ]) ?>
  </p>

  <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
      'ID',
      'CLASS',
      'METHOD',
      'TOTAL_REQUESTS',
      'MAX_REQUEST',
      'EXPIRE_TTL',
      'CREATED_AT',
      'UPDATED_AT',
      'DELETED_AT',
    ],
  ]) ?>

</div>