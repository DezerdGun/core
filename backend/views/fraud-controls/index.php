<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\search\SearchFraudControls */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Fraud Controls';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="fraud-controls-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
      <?= Html::a('Create Fraud Controls', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

  <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

  <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
      ['class' => 'yii\grid\SerialColumn'],

      'id',
      'route',
      'session_availability:boolean',
      'score',
      'alerts:ntext',
      //'status',
      //'stop_message',
      //'stop_code',
      //'created_at',
      //'updated_at',
      'white_list:ntext',
      [
        'class' => ActionColumn::className(),
        'urlCreator' => function ($action, \common\models\FraudControls $model, $key, $index, $column) {
          return Url::toRoute([$action, 'id' => $model->id]);
        }
      ],
    ],
  ]); ?>


</div>