<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\UserApplicationsApprovedOrConfirmed */

$this->title = 'Update User Applications Approved Or Confirmed: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'User Applications Approved Or Confirmeds', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="user-applications-approved-or-confirmed-update">

  <?= $this->render('_form', [
    'model' => $model,
  ]) ?>

</div>