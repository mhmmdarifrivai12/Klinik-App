<?php
class PendaftaranController extends Controller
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
                'expression' => 'Yii::app()->user->getState("role") === "pendaftaran" || Yii::app()->user->getState("role") === "admin"',
            ],
            ['deny', 'users' => ['*']],
        ];
    }

    // Halaman dashboard pasien terbaru (list)
    public function actionDashboard()
    {
        $criteria = new CDbCriteria();
        $criteria->order = 'created_at DESC';

        $count = Pasien::model()->count($criteria);
        $pages = new CPagination($count);
        $pages->pageSize = 10;
        $pages->applyLimit($criteria);

        $models = Pasien::model()->findAll($criteria);

        $this->render('dashboard', [
            'models' => $models,
            'pages' => $pages,
        ]);
    }

    // Detail data pasien
    public function actionView($id)
    {
        $model = Pasien::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'Data pasien tidak ditemukan.');

        $this->render('view', ['model' => $model]);
    }

    public function actionIndex()
    {
        // Misal langsung redirect ke create
        $this->redirect(['dashboard']);
    }

    // Form pendaftaran pasien baru + simpan pasien dan kunjungan
    public function actionCreate()
    {
        $model = new Pasien;
        $model->jenis_kunjungan = '';

        if (isset($_POST['Pasien'])) {
            $model->attributes = $_POST['Pasien'];
            if ($model->validate()) {
                $transaction = Yii::app()->db->beginTransaction();
                try {
                    if ($model->save(false)) {
                        $kunjungan = new Kunjungan;
                        $kunjungan->pasien_id = $model->id;
                        $kunjungan->tanggal_kunjungan = date('Y-m-d H:i:s');
                        $kunjungan->jenis_kunjungan = $model->jenis_kunjungan;
                        $kunjungan->status = 'pendaftaran';
                        $kunjungan->created_by = Yii::app()->user->id;
                        if (!$kunjungan->save(false)) {
                            throw new Exception('Gagal simpan kunjungan');
                        }
                        $transaction->commit();
                        Yii::app()->user->setFlash('success', 'Pasien dan kunjungan berhasil disimpan.');
                        $this->redirect(['index']);
                    }
                } catch (Exception $e) {
                    $transaction->rollback();
                    Yii::app()->user->setFlash('error', 'Terjadi kesalahan: ' . $e->getMessage());
                }
            }
        }

        $this->render('create', ['model' => $model]);
    }

     // Update data pasien
    public function actionUpdate($id)
    {
        $model = $this->loadModel($id);
        $model->jenis_kunjungan = ''; // opsional, kalau mau diupdate

        if (isset($_POST['Pasien'])) {
            $model->attributes = $_POST['Pasien'];

            if ($model->save()) {
                Yii::app()->user->setFlash('success', 'Data pasien berhasil diupdate.');
                $this->redirect(['view', 'id' => $model->id]);
            }
        }

        $this->render('update', ['model' => $model]);
    }

    // Delete pasien (dan cascade delete kunjungan, kunjungan_obat, dll kalau sudah di DB)
    public function actionDelete($id)
    {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->loadModel($id);
            $model->delete();

            if (!isset($_GET['ajax'])) {
                $this->redirect(['index']);
            }
        } else {
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
        }
    }

    // Helper loadModel
    protected function loadModel($id)
    {
        $model = Pasien::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'Data pasien tidak ditemukan.');
        return $model;
    }
    
public function actionAmbilAntrian($pasien_id)
{
    $pasien = Pasien::model()->findByPk($pasien_id);
    if ($pasien === null) {
        throw new CHttpException(404, 'Pasien tidak ditemukan.');
    }

    $today = date('Y-m-d');
    $countToday = Kunjungan::model()->count("DATE(tanggal_kunjungan) = :today", [':today' => $today]);
    $nomor_antrian = $countToday + 1;

    $kunjungan = new Kunjungan();
    $kunjungan->pasien_id = $pasien_id;
    $kunjungan->tanggal_kunjungan = date('Y-m-d H:i:s');
    $kunjungan->jenis_kunjungan = 'Pasien Lama';
    $kunjungan->status = 'pendaftaran';
    $kunjungan->created_by = Yii::app()->user->id;

    if ($kunjungan->save()) {
        $this->render('antrianSukses', [
            'kunjungan' => $kunjungan,
            'nomor_antrian' => $nomor_antrian,
        ]);
    } else {
        Yii::app()->user->setFlash('error', 'Gagal membuat antrian baru.');
        $this->redirect(['dashboard']);
    }
}


    
}
