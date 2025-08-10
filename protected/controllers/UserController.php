<?php
class UserController extends Controller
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
                'expression' => 'Yii::app()->user->getState("role")==="admin"',
            ],
            ['deny', 'users' => ['*']],
        ];
    }
    public function getViewPath()
    {
        return Yii::getPathOfAlias('application.views.admin.user');
    }


    public function actionIndex()
    {
        $model = new User('search');
        $model->unsetAttributes();
        if (isset($_GET['User'])) {
            $model->attributes = $_GET['User'];
        }
        $this->render('index', ['model' => $model]);
    }

    public function actionCreate()
    {
        $model = new User('create');

        if (isset($_POST['User'])) {
            $model->attributes = $_POST['User'];

            if ($model->save()) {
                Yii::app()->user->setFlash('success', 'User berhasil dibuat.');
                $this->redirect(array('user/index'));
            }
        }

        $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = User::model()->findByPk($id);
        if (!$model)
            throw new CHttpException(404, 'Data tidak ditemukan.');

        // Set scenario kalau perlu, misal 'update'
        $model->setScenario('update');

        // Password di-set kosong supaya form kosong saat load
        $model->password = '';
        $model->password_repeat = '';

        if (isset($_POST['User'])) {
            // Ambil input password dulu
            $inputPassword = $_POST['User']['password'];

            $model->attributes = $_POST['User'];

            // Jika password kosong, jangan ubah password lama
            if (empty($inputPassword)) {
                // Ambil password lama dari DB agar tidak berubah
                $model->password = $model->getOldAttribute('password');
            } else {
                // Password baru, hashing di model beforeSave harus dilakukan
                $model->password = $inputPassword;
            }

            if ($model->save()) {
                Yii::app()->user->setFlash('success', 'User berhasil diupdate.');
                $this->redirect(['index']);
            }
        }

        $this->render('update', ['model' => $model]);
    }


    public function actionDelete($id)
    {
        // hilangkan cek isPostRequest, tapi hati-hati risiko CSRF
        $model = User::model()->findByPk($id);
        if ($model)
            $model->delete();
        if (!isset($_GET['ajax']))
            $this->redirect(['index']);
    }

}
