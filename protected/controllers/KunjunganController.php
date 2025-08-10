<?php
class KunjunganController extends Controller
{
    public $layout = '//layouts/column2';

    public function filters()
    {
        return ['accessControl'];
    }

    public function accessRules()
    {
        return [
            ['allow', 'roles'=>['admin','pendaftaran','dokter','kasir']],
            ['deny', 'users'=>['*']],
        ];
    }

    public function actionView($id)
    {
        $model = $this->loadModel($id);
        $this->render('view', ['model' => $model]);
    }

    protected function loadModel($id)
    {
        $model = Kunjungan::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'Data kunjungan tidak ditemukan.');
        return $model;
    }

    public function actionIndex()
    {
        $model = new Kunjungan('search');
        $model->unsetAttributes();

        if(isset($_GET['Kunjungan'])) {
            $model->attributes = $_GET['Kunjungan'];
        }

        $this->render('index', ['model'=>$model]);
    }

    // Create: pendaftaran kunjungan dengan pencarian pasien lama
    public function actionCreate()
    {
        $model = new Kunjungan;
        $pasienModel = new Pasien('search');
        $pasienModel->unsetAttributes();

        if (isset($_GET['Pasien'])) {
            $pasienModel->attributes = $_GET['Pasien'];
        }

        if(isset($_POST['Kunjungan'])) {
            $model->attributes = $_POST['Kunjungan'];
            $model->tanggal_kunjungan = date('Y-m-d H:i:s');
            $model->status = 'pendaftaran';
            $model->created_by = Yii::app()->user->id;

            if($model->save()) {
                Yii::app()->user->setFlash('success', 'Kunjungan berhasil dibuat.');
                $this->redirect(['index']);
            }
        }

        $this->render('create', [
            'model' => $model,
            'pasienModel' => $pasienModel,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->loadModel($id);

        if (isset($_POST['Kunjungan'])) {
            $model->attributes = $_POST['Kunjungan'];
            if ($model->save()) {
                $this->redirect(['view', 'id' => $model->id]);
            }
        }

        $pasienList = CHtml::listData(Pasien::model()->findAll(), 'id', 'nama');

        $this->render('update', [
            'model' => $model,
            'pasienList' => $pasienList,
        ]);
    }

    public function actionDelete($id)
    {
        if (Yii::app()->request->isPostRequest) {
            $this->loadModel($id)->delete();

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : ['index']);
        } else {
            throw new CHttpException(400, 'Invalid request. Delete operation must be via POST.');
        }
    }
}
