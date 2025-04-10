<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\UserApplicationsApprovedOrConfirmed */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Подтверждено или отказано', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="user-applications-approved-or-confirmed-view">

    <p>
      <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
      <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
        'class' => 'btn btn-danger',
        'data' => [
          'confirm' => 'Вы уверены, что хотите удалить этот элемент?',
          'method' => 'post',
        ],
      ]) ?>
    </p>

  <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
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
    ],
  ]) ?>

</div>