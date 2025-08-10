<?php
class PegawaiController extends Controller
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
            ['deny', 'users' => ['*']],
        ];
    }

    public function getViewPath()
    {
        return Yii::getPathOfAlias('application.views.admin.pegawai');
    }

    public function actionIndex()
    {
        $model = new Pegawai('search');
        $model->unsetAttributes();
        if (isset($_GET['Pegawai'])) {
            $model->attributes = $_GET['Pegawai'];
        }
        $this->render('index', ['model' => $model]);
    }

    public function actionCreate()
    {
        $model = new Pegawai;

        if (isset($_POST['Pegawai'])) {
            $model->attributes = $_POST['Pegawai'];
            if ($model->save()) {
                Yii::app()->user->setFlash('success', 'Pegawai berhasil ditambahkan.');
                $this->redirect(['index']);
            }
        }

        // Ambil list user untuk dropdown
        $users = Users::model()->findAll();
        $listUsers = CHtml::listData($users, 'id', 'username');

        $this->render('create', ['model' => $model, 'listUsers' => $listUsers]);
    }

    public function actionUpdate($id)
    {
        $model = Pegawai::model()->findByPk($id);
        if (!$model) throw new CHttpException(404, 'Data tidak ditemukan.');

        if (isset($_POST['Pegawai'])) {
            $model->attributes = $_POST['Pegawai'];
            if ($model->save()) {
                Yii::app()->user->setFlash('success', 'Pegawai berhasil diupdate.');
                $this->redirect(['index']);
            }
        }

        $users = Users::model()->findAll();
        $listUsers = CHtml::listData($users, 'id', 'username');

        $this->render('update', ['model' => $model, 'listUsers' => $listUsers]);
    }

    public function actionDelete($id)
    {
        if (Yii::app()->request->isPostRequest) {
            $model = Pegawai::model()->findByPk($id);
            if ($model) $model->delete();
            if (!isset($_GET['ajax'])) $this->redirect(['index']);
        } else {
            throw new CHttpException(400, 'Invalid request');
        }
    }
}
