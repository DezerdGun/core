<?php

namespace backend\controllers;

use common\models\RateLimiter;

use common\models\search\SearchRateLimiter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * RateLimiterController implements the CRUD actions for RateLimiter model.
 */
class RateLimiterController extends Controller
{
  /**
   * @inheritDoc
   */
  public function behaviors()
  {
    return array_merge(
      parent::behaviors(),
      [
        'verbs' => [
          'class' => VerbFilter::className(),
          'actions' => [
            'delete' => ['POST'],
          ],
        ],
      ]
    );
  }

  /**
   * Lists all RateLimiter models.
   *
   * @return string
   */
  public function actionIndex()
  {
    $searchModel = new SearchRateLimiter();
    $dataProvider = $searchModel->search($this->request->queryParams);

    return $this->render('index', [
      'searchModel' => $searchModel,
      'dataProvider' => $dataProvider,
    ]);
  }

  /**
   * Displays a single RateLimiter model.
   * @param int $ID ID
   * @return string
   * @throws NotFoundHttpException if the model cannot be found
   */
  public function actionView($ID)
  {
    return $this->render('view', [
      'model' => $this->findModel($ID),
    ]);
  }

  /**
   * Creates a new RateLimiter model.
   * If creation is successful, the browser will be redirected to the 'view' page.
   * @return string|\yii\web\Response
   */
  public function actionCreate()
  {
    $model = new RateLimiter();

    if ($this->request->isPost) {
      if ($model->load($this->request->post()) && $model->save()) {
        return $this->redirect(['view', 'ID' => $model->ID]);
      }
    } else {
      $model->loadDefaultValues();
    }

    return $this->render('create', [
      'model' => $model,
    ]);
  }

  /**
   * Updates an existing RateLimiter model.
   * If update is successful, the browser will be redirected to the 'view' page.
   * @param int $ID ID
   * @return string|\yii\web\Response
   * @throws NotFoundHttpException if the model cannot be found
   */
  public function actionUpdate($ID)
  {
    $model = $this->findModel($ID);

    if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
      return $this->redirect(['view', 'ID' => $model->ID]);
    }

    return $this->render('update', [
      'model' => $model,
    ]);
  }

  /**
   * Deletes an existing RateLimiter model.
   * If deletion is successful, the browser will be redirected to the 'index' page.
   * @param int $ID ID
   * @return \yii\web\Response
   * @throws NotFoundHttpException if the model cannot be found
   */
  public function actionDelete($ID)
  {
    $this->findModel($ID)->delete();

    return $this->redirect(['index']);
  }

  /**
   * Finds the RateLimiter model based on its primary key value.
   * If the model is not found, a 404 HTTP exception will be thrown.
   * @param int $ID ID
   * @return RateLimiter the loaded model
   * @throws NotFoundHttpException if the model cannot be found
   */
  protected function findModel($ID)
  {
    if (($model = RateLimiter::findOne(['ID' => $ID])) !== null) {
      return $model;
    }

    throw new NotFoundHttpException('The requested page does not exist.');
  }
}