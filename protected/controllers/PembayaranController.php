<?php
class PembayaranController extends Controller
{
    public $layout='//layouts/column2';

    public function filters()
    {
        return ['accessControl'];
    }

    public function accessRules()
    {
        return [
            ['allow', 'roles'=>['admin','kasir']], // misal hanya admin & kasir boleh akses pembayaran
            ['deny', 'users'=>['*']],
        ];
    }

    public function actionIndex()
    {
        $model = new Pembayaran('search');
        $model->unsetAttributes();
        if(isset($_GET['Pembayaran']))
            $model->attributes=$_GET['Pembayaran'];

        $this->render('index', ['model'=>$model]);
    }

    public function actionView($id)
    {
        $model = $this->loadModel($id);
        $this->render('view', ['model'=>$model]);
    }

    public function actionCreate()
    {
        $model = new Pembayaran;

        if(isset($_POST['Pembayaran']))
        {
            $model->attributes=$_POST['Pembayaran'];
            $model->tanggal_bayar = date('Y-m-d H:i:s');
            $model->kasir_id = Yii::app()->user->getState('pegawai_id'); // harus diset saat login

            // otomatis hitung total bayar jika ingin, tapi bisa input manual juga
            if ($model->total_bayar === null) {
                $model->total_bayar = $model->total_tindakan + $model->total_obat;
            }

            if($model->save())
            {
                Yii::app()->user->setFlash('success', 'Pembayaran berhasil disimpan.');
                $this->redirect(['view', 'id'=>$model->id]);
            }
        }

        $this->render('create', ['model'=>$model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->loadModel($id);

        if(isset($_POST['Pembayaran']))
        {
            $model->attributes=$_POST['Pembayaran'];
            if($model->save())
            {
                Yii::app()->user->setFlash('success', 'Pembayaran berhasil diperbarui.');
                $this->redirect(['view', 'id'=>$model->id]);
            }
        }

        $this->render('update', ['model'=>$model]);
    }

    public function actionDelete($id)
    {
        if(Yii::app()->request->isPostRequest)
        {
            $this->loadModel($id)->delete();

            if(!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : ['index']);
        }
        else
            throw new CHttpException(400,'Invalid request.');
    }

    public function loadModel($id)
    {
        $model = Pembayaran::model()->findByPk($id);
        if($model===null)
            throw new CHttpException(404,'Data tidak ditemukan.');
        return $model;
    }
}
