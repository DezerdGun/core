<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Коды операций Tieto';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tieto-action-codes-index">
  <p>
    <?= Html::a('Добавить', ['create'], ['class' => 'btn btn-success']) ?>
  </p>


  <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
      ['class' => 'yii\grid\SerialColumn'],

      'id',
      'code',
      'short',
      'full',
      'stop_usage',
      'status_usage',
      'translation_key',
      'transaction_status',
      'created_at',
      'updated_at',
      'deleted_at',
      [
        'class' => ActionColumn::className(),
        'urlCreator' => function ($action, \common\models\TietoActionCodes $model, $key, $index, $column) {
          return Url::toRoute([$action, 'id' => $model->id]);
        }
      ],
    ],
  ]); ?>


</div>