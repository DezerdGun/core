<?php

use common\models\EmojiText;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\search\SearchEmojiText */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Emoji Texts';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="emoji-text-index">

  <h1><?= Html::encode($this->title) ?></h1>

  <p>
    <?= Html::a('Create Emoji Text', ['create'], ['class' => 'btn btn-success']) ?>
  </p>

  <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

  <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
      ['class' => 'yii\grid\SerialColumn'],

      'id',
      'text:ntext',
      'detected_emojis:ntext',
      [
        'class' => ActionColumn::className(),
        'urlCreator' => function ($action, EmojiText $model, $key, $index, $column) {
          return Url::toRoute([$action, 'id' => $model->id]);
        }
      ],
    ],
  ]); ?>


</div>