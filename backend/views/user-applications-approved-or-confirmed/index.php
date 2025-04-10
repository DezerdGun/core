<?php

use common\models\UserApplicationsApprovedOrConfirmed;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\search\UserApplicationsApprovedOrConfirmedSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Подтверждено или отказано';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-applications-approved-or-confirmed-index">

  <p>
    <?= Html::a('Добавить', ['create'], ['class' => 'btn btn-success']) ?>
  </p>

  <?php  echo $this->render('_search', ['model' => $searchModel]); ?>

  <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
      ['class' => 'yii\grid\SerialColumn'],

      'id',
      'type',
      'text:ntext',
      'state',
      'user_id',
      'customer',
      'branch',
      'operator_login',
      'branch_id',
      'abs_app_id',
      'create_at',
      'accept_at',
      'update_at',
      'custom_design',
      'product_id',
      'target_mfo',
      [
        'class' => ActionColumn::className(),
        'urlCreator' => function ($action, UserApplicationsApprovedOrConfirmed $model, $key, $index, $column) {
          return Url::toRoute([$action, 'id' => $model->id]);
        }
      ],
    ],
  ]); ?>


</div>