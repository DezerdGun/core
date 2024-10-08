<?php

namespace backend\controllers;

use common\models\EmojiText;
use common\models\search\SearchEmojiText;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * EmojiTextController implements the CRUD actions for EmojiText model.
 */
class EmojiTextController extends Controller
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
   * Lists all EmojiText models.
   *
   * @return string
   */
  public function actionIndex()
  {
    $searchModel = new SearchEmojiText();
    $dataProvider = $searchModel->search($this->request->queryParams);

    return $this->render('index', [
      'searchModel' => $searchModel,
      'dataProvider' => $dataProvider,
    ]);
  }

  /**
   * Displays a single EmojiText model.
   * @param int $id ID
   * @return string
   * @throws NotFoundHttpException if the model cannot be found
   */
  public function actionView($id)
  {
    return $this->render('view', [
      'model' => $this->findModel($id),
    ]);
  }

  /**
   * Creates a new EmojiText model.
   * If creation is successful, the browser will be redirected to the 'view' page.
   * @return string|\yii\web\Response
   */
  public function actionCreate()
  {
    $model = new EmojiText();

    if ($model->load(Yii::$app->request->post())) {
      $model->detected_emojis = json_encode(Yii::$app->emojiDetector->detectAll($model->text));
      if ($model->save()) {
        return $this->redirect(['view', 'id' => $model->id]);
      }
    }

    return $this->render('create', ['model' => $model]);
  }

  /**
   * Updates an existing EmojiText model.
   * If update is successful, the browser will be redirected to the 'view' page.
   * @param int $id ID
   * @return string|\yii\web\Response
   * @throws NotFoundHttpException if the model cannot be found
   */
  public function actionUpdate($id)
  {
    $model = $this->findModel($id);

    if ($model->load(Yii::$app->request->post())) {
      // Detect emojis in the text input
      $detectedEmojis = Yii::$app->emojiDetector->detectAll($model->text);
      // Convert detected emojis to JSON format
      $model->detected_emojis = json_encode($detectedEmojis);

      // Attempt to save the model
      if ($model->save()) {
        // Redirect to the view page on success
        return $this->redirect(['view', 'id' => $model->id]);
      } else {
        // Optional: Handle validation errors here
        Yii::$app->session->setFlash('error', 'Error while saving the model.');
      }
    }

    // Detect emojis in the current model text for display
    echo '<pre>'; print_r( Yii::$app->emojiDetector); exit();
    $detectedEmojis = Yii::$app->emojiDetector->detect($model->text);
    echo "<pre>"; print_r($detectedEmojis); echo "</pre>"; exit();

    // Render the update view with the model and detected emojis
    return $this->render('update', [
      'model' => $model,
      'detectedEmojis' => $detectedEmojis,
    ]);
  }


  /**
   * Deletes an existing EmojiText model.
   * If deletion is successful, the browser will be redirected to the 'index' page.
   * @param int $id ID
   * @return \yii\web\Response
   * @throws NotFoundHttpException if the model cannot be found
   */
  public function actionDelete($id)
  {
    $this->findModel($id)->delete();

    return $this->redirect(['index']);
  }

  /**
   * Finds the EmojiText model based on its primary key value.
   * If the model is not found, a 404 HTTP exception will be thrown.
   * @param int $id ID
   * @return EmojiText the loaded model
   * @throws NotFoundHttpException if the model cannot be found
   */
  protected function findModel($id)
  {
    if (($model = EmojiText::findOne(['id' => $id])) !== null) {
      return $model;
    }

    throw new NotFoundHttpException('The requested page does not exist.');
  }
}