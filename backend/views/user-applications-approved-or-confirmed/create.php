<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\UserApplicationsApprovedOrConfirmed */

$this->title = 'Добавить';
$this->params['breadcrumbs'][] = ['label' => 'Подтверждено или отказано', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-applications-approved-or-confirmed-create">

  <?= $this->render('_form', [
    'model' => $model,
  ]) ?>

</div>