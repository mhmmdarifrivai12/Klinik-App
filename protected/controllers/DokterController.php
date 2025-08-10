<?php
class DokterController extends Controller
{
    public function filters()
    {
        return [
            'accessControl',
        ];
    }

    public function accessRules()
    {
        return [
            ['allow',
                'actions'=>['index', 'inputTindakanObat', 'view', 'riwayatTindakan', 'viewTindakan', 'selesai', 'DeleteTindakan'],
                'users'=>['@'], // sementara semua user login boleh akses
                //'roles'=>['dokter'], // aktifkan kalau sudah implementasi role
            ],
            ['deny',
                'users'=>['*'],
            ],
        ];
    }

    public function actionInputTindakanObat($kunjungan_id)
    {
        $kunjungan = Kunjungan::model()->findByPk($kunjungan_id);
        if ($kunjungan === null) {
            throw new CHttpException(404, 'Kunjungan tidak ditemukan');
        }

        $userId = Yii::app()->user->id;
        $dokter = Pegawai::model()->find('user_id=:userId', [':userId' => $userId]);
        if ($dokter === null) {
            Yii::app()->user->setFlash('error', 'Pegawai (dokter) tidak ditemukan untuk user ini.');
            $this->redirect(['dokter/index']);
            return;
        }

        $modelTindakan = new KunjunganTindakan;
        $modelObat = new KunjunganObat;

        $listTindakan = CHtml::listData(Tindakan::model()->findAll(), 'id', 'nama');
        $listObat = CHtml::listData(Obat::model()->findAll(), 'id', 'nama');

        if (isset($_POST['KunjunganTindakan'], $_POST['KunjunganObat'])) {
            $modelTindakan->attributes = $_POST['KunjunganTindakan'];
            $modelTindakan->kunjungan_id = $kunjungan->id;
            $modelTindakan->dokter_id = $dokter->id;

            $modelObat->attributes = $_POST['KunjunganObat'];
            $modelObat->kunjungan_id = $kunjungan->id;

            $validTindakan = $modelTindakan->validate();
            $validObat = $modelObat->validate();

            if ($validTindakan && $validObat) {
                $transaction = Yii::app()->db->beginTransaction();
                try {
                    $modelTindakan->save(false);
                    $modelObat->save(false);
                    $transaction->commit();

                    Yii::app()->user->setFlash('success', 'Tindakan dan obat berhasil disimpan.');
                    $this->redirect(['dokter/riwayatTindakan', 'id' => $kunjungan->id]);
                    return;
                } catch (Exception $e) {
                    $transaction->rollback();
                    Yii::app()->user->setFlash('error', 'Gagal menyimpan: ' . $e->getMessage());
                }
            } else {
                Yii::app()->user->setFlash('error', 'Perbaiki input tindakan dan obat.');
            }
        }

        $this->render('inputTindakanObat', compact('kunjungan', 'modelTindakan', 'modelObat', 'listTindakan', 'listObat'));
    }

    public function actionIndex($kunjungan_id = null)
    {
        if ($kunjungan_id !== null) {
            $kunjungan = Kunjungan::model()->findByPk($kunjungan_id);
            if ($kunjungan === null)
                throw new CHttpException(404, 'Data kunjungan tidak ditemukan.');
        } else {
            $kunjungan = null;
        }

        $dataProvider = new CActiveDataProvider('Kunjungan', [
            'criteria' => ['order' => 'tanggal_kunjungan DESC'],
            'pagination' => ['pageSize' => 15],
        ]);

        $this->render('index', compact('dataProvider', 'kunjungan'));
    }

    public function actionView($id)
    {
        $kunjungan = Kunjungan::model()->with(['pasien', 'kunjunganTindakan.tindakan', 'kunjunganObat.obat'])->findByPk($id);
        if (!$kunjungan) {
            throw new CHttpException(404, 'Data kunjungan tidak ditemukan.');
        }

        $this->render('view', compact('kunjungan'));
    }

    public function actionRiwayatTindakan()
    {
        $userId = Yii::app()->user->id;
        $dokter = Pegawai::model()->find('user_id=:userId', [':userId' => $userId]);
        if (!$dokter) {
            throw new CHttpException(404, 'Dokter tidak ditemukan untuk user ini.');
        }

        $riwayat = KunjunganTindakan::model()->with(['kunjungan.pasien', 'tindakan', 'dokter'])
            ->findAll('dokter_id=:dokterId', [':dokterId' => $dokter->id]);

        $this->render('riwayatTindakan', compact('riwayat'));
    }

    public function actionViewTindakan($id)
    {
        $model = KunjunganTindakan::model()->with(['kunjungan.pasien', 'tindakan', 'dokter'])->findByPk($id);
        if (!$model) {
            throw new CHttpException(404, 'Data tindakan tidak ditemukan.');
        }

        $this->render('viewTindakan', compact('model'));
    }

    public function actionSelesai($id)
    {
        $kunjungan = Kunjungan::model()->findByPk($id);
        if ($kunjungan === null) {
            throw new CHttpException(404, 'Data kunjungan tidak ditemukan.');
        }

        // Ubah status ke 'selesai'
        $kunjungan->status = 'selesai';
        $kunjungan->updated_at = new CDbExpression('NOW()');
        $kunjungan->updated_by = Yii::app()->user->id;

        if ($kunjungan->save(false, ['status', 'updated_at', 'updated_by'])) {
            Yii::app()->user->setFlash('success', 'Status kunjungan berhasil diubah menjadi selesai.');
        } else {
            Yii::app()->user->setFlash('error', 'Gagal mengubah status kunjungan.');
        }

        // Redirect kembali ke index (atau halaman sebelumnya)
        $this->redirect(['index']);
    }

    public function actionDeleteTindakan($id)
    {
        $model = KunjunganTindakan::model()->findByPk($id);
        if ($model === null) {
            throw new CHttpException(404, 'Data tindakan tidak ditemukan.');
        }

        // Pastikan hanya dokter terkait yang bisa menghapus (optional, untuk keamanan)
        $userId = Yii::app()->user->id;
        $dokter = Pegawai::model()->find('user_id=:userId', [':userId' => $userId]);
        if ($dokter === null || $model->dokter_id != $dokter->id) {
            throw new CHttpException(403, 'Anda tidak berhak menghapus tindakan ini.');
        }

        // Hapus tindakan
        if ($model->delete()) {
            Yii::app()->user->setFlash('success', 'Tindakan berhasil dihapus.');
        } else {
            Yii::app()->user->setFlash('error', 'Gagal menghapus tindakan.');
        }

        // Redirect kembali ke halaman riwayat tindakan dokter
        $this->redirect(['dokter/riwayatTindakan']);
    }


}
