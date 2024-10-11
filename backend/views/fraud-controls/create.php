<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\FraudControls */

$this->title = 'Create Fraud Controls';
$this->params['breadcrumbs'][] = ['label' => 'Fraud Controls', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="fraud-controls-create">

    <h1><?= Html::encode($this->title) ?></h1>

  <?= $this->render('_form', [
    'model' => $model,
  ]) ?>

</div>