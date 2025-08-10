<?php
class WilayahController extends Controller
{
    public $layout = '//layouts/column2';

    public function filters()
    {
        return ['accessControl'];
    }

    public function getViewPath()
    {
        return Yii::getPathOfAlias('application.views.admin.wilayah');
    }

    public function accessRules()
    {
        return [
            [
                'allow',
                'expression' => 'Yii::app()->user->getState("role") === "admin"'
            ],
            ['deny', 'users'=>['*']],
        ];
    }


    public function actionIndex()
    {
        $model = new Wilayah('search');
        $model->unsetAttributes();
        if(isset($_GET['Wilayah'])) {
            $model->attributes = $_GET['Wilayah'];
        }
        $this->render('index', ['model'=>$model]);
    }

    public function actionCreate()
    {
        $model = new Wilayah;
        if(isset($_POST['Wilayah'])) {
            $model->attributes = $_POST['Wilayah'];
            if($model->save()) {
                Yii::app()->user->setFlash('success', 'Wilayah berhasil ditambahkan.');
                $this->redirect(['index']);
            }
        }
        $this->render('create', ['model'=>$model]);
    }

    public function actionUpdate($id)
    {
        $model = Wilayah::model()->findByPk($id);
        if(!$model) throw new CHttpException(404, 'Data tidak ditemukan.');

        if(isset($_POST['Wilayah'])) {
            $model->attributes = $_POST['Wilayah'];
            if($model->save()) {
                Yii::app()->user->setFlash('success', 'Wilayah berhasil diupdate.');
                $this->redirect(['index']);
            }
        }
        $this->render('update', ['model'=>$model]);
    }

    public function actionDelete($id)
    {
        if(Yii::app()->request->isPostRequest) {
            $model = Wilayah::model()->findByPk($id);
            if($model) $model->delete();
            if(!isset($_GET['ajax'])) $this->redirect(['index']);
        } else {
            throw new CHttpException(400, 'Invalid request');
        }
    }
}
