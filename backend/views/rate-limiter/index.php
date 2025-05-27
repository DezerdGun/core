<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\search\SearchRateLimiter */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Rate Limiters';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rate-limiter-index">

  <p>
    <?= Html::a('Create Rate Limiter', ['create'], ['class' => 'btn btn-success']) ?>
  </p>
    <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
      ['class' => 'yii\grid\SerialColumn'],

      'ID',
      'CLASS',
      'METHOD',
      'TOTAL_REQUESTS',
      'MAX_REQUEST',
      //'EXPIRE_TTL',
      //'CREATED_AT',
      //'UPDATED_AT',
      //'DELETED_AT',
      [
        'class' => ActionColumn::className(),
        'urlCreator' => function ($action, \common\models\RateLimiter $model, $key, $index, $column) {
          return Url::toRoute([$action, 'ID' => $model->ID]);
        }
      ],
    ],
  ]); ?>


</div>