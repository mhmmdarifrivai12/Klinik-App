<?php
class ObatController extends Controller
{
    public $layout = '//layouts/column2';

    public function filters()
    {
        return ['accessControl'];
    }

    public function accessRules()
    {
        return [
            [
                'allow',
                'expression' => 'Yii::app()->user->getState("role") === "admin"',
            ],
            ['deny', 'users'=>['*']],
        ];
    }

    public function getViewPath()
    {
        return Yii::getPathOfAlias('application.views.admin.obat');
    }

    public function actionIndex()
    {
        $model = new Obat('search');
        $model->unsetAttributes();
        if(isset($_GET['Obat'])) {
            $model->attributes = $_GET['Obat'];
        }
        $this->render('index', ['model'=>$model]);
    }

    public function actionCreate()
    {
        $model = new Obat;
        if(isset($_POST['Obat'])) {
            $model->attributes = $_POST['Obat'];
            if($model->save()) {
                Yii::app()->user->setFlash('success', 'Obat berhasil ditambahkan.');
                $this->redirect(['index']);
            }
        }
        $this->render('create', ['model'=>$model]);
    }

    public function actionUpdate($id)
    {
        $model = Obat::model()->findByPk($id);
        if(!$model) throw new CHttpException(404, 'Data tidak ditemukan.');

        if(isset($_POST['Obat'])) {
            $model->attributes = $_POST['Obat'];
            if($model->save()) {
                Yii::app()->user->setFlash('success', 'Obat berhasil diupdate.');
                $this->redirect(['index']);
            }
        }
        $this->render('update', ['model'=>$model]);
    }

    public function actionDelete($id)
    {
        if(Yii::app()->request->isPostRequest) {
            $model = Obat::model()->findByPk($id);
            if($model) $model->delete();
            if(!isset($_GET['ajax'])) $this->redirect(['index']);
        } else {
            throw new CHttpException(400, 'Invalid request');
        }
    }
}
