<?php
class TindakanController extends Controller
{
    public $layout='//layouts/column2';

    public function filters()
    {
        return ['accessControl'];
    }

    public function accessRules()
    {
        return array(
            array('allow',
                'roles' => array('dokter', 'admin'),
            ),
            array('deny',
                'users' => array('*'),
            ),
        );
    }

    public function getViewPath()
    {
        return Yii::getPathOfAlias('application.views.admin.tindakan');
    }

    public function actionIndex()
    {
        $model = new Tindakan('search');
        $model->unsetAttributes();

        if(isset($_GET['Tindakan'])) {
            $model->attributes = $_GET['Tindakan'];
        }

        $this->render('index', ['model'=>$model]);
    }

    public function actionCreate()
    {
        $model = new Tindakan;

        if(isset($_POST['Tindakan'])) {
            $model->attributes = $_POST['Tindakan'];
            if($model->save()) {
                Yii::app()->user->setFlash('success', 'Tindakan berhasil ditambahkan.');
                $this->redirect(['index']);
            }
        }

        $this->render('create', ['model'=>$model]);
    }

    public function actionUpdate($id)
    {
        $model = Tindakan::model()->findByPk($id);
        if(!$model) throw new CHttpException(404, 'Data tidak ditemukan.');

        if(isset($_POST['Tindakan'])) {
            $model->attributes = $_POST['Tindakan'];
            if($model->save()) {
                Yii::app()->user->setFlash('success', 'Tindakan berhasil diupdate.');
                $this->redirect(['index']);
            }
        }

        $this->render('update', ['model'=>$model]);
    }

    public function actionDelete($id)
    {
        if(Yii::app()->request->isPostRequest) {
            $model = Tindakan::model()->findByPk($id);
            if($model) $model->delete();
            if(!isset($_GET['ajax'])) $this->redirect(['index']);
        } else {
            throw new CHttpException(400, 'Invalid request');
        }
    }
}
