<?php

use common\models\EmojisList;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\search\SearchEmojisList */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Emojis Lists';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="emojis-list-index">

  <h1><?= Html::encode($this->title) ?></h1>

  <p>
    <?= Html::a('Create Emojis List', ['create'], ['class' => 'btn btn-success']) ?>
  </p>

  <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

  <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
      ['class' => 'yii\grid\SerialColumn'],

      'id',
      'chars',
      'group',
      'number',
      'code',
      //'shortname',
      [
        'class' => ActionColumn::className(),
        'urlCreator' => function ($action, EmojisList $model, $key, $index, $column) {
          return Url::toRoute([$action, 'id' => $model->id]);
        }
      ],
    ],
  ]); ?>


</div>