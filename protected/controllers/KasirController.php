<?php

require_once(Yii::getPathOfAlias('application.vendors.dompdf') . DIRECTORY_SEPARATOR . 'autoload.php');
use Dompdf\Dompdf;

class KasirController extends Controller
{
    public function filters()
    {
        return [
            'accessControl',
        ];
    }

    public function accessRules()
    {
        return array(
            array(
                'allow',
                'actions' => array('index', 'view', 'bayar', 'exportPdf'), // tambahkan exportPdf di sini
                'expression' => 'Yii::app()->user->getState("role") === "kasir" || Yii::app()->user->getState("role") === "admin"',
            ),
            array(
                'deny',
                'users' => array('*'),
            ),
        );
    }
    /**
     * Tampilkan daftar kunjungan dengan status 'selesai' yang belum dibayar
     */
    public function actionIndex()
    {
        $criteria = new CDbCriteria();
        $criteria->with = ['pasien'];
        $criteria->condition = "status = 'selesai' AND t.id NOT IN (SELECT kunjungan_id FROM pembayaran)";
        $criteria->order = 'tanggal_kunjungan DESC';

        $dataProvider = new CActiveDataProvider('Kunjungan', [
            'criteria' => $criteria,
            'pagination' => ['pageSize' => 20],
        ]);

        $this->render('index', ['dataProvider' => $dataProvider]);
    }

    /**
     * Detail tagihan kunjungan: rincian tindakan dan obat
     */
    public function actionView($id)
    {
        $kunjungan = Kunjungan::model()->with(['pasien', 'kunjunganTindakan.tindakan', 'kunjunganObat.obat'])->findByPk($id);
        if (!$kunjungan) {
            throw new CHttpException(404, 'Kunjungan tidak ditemukan.');
        }

        $totalTindakan = 0;
        foreach ($kunjungan->kunjunganTindakan as $tindakan) {
            $totalTindakan += $tindakan->tindakan->biaya;
        }

        $totalObat = 0;
        foreach ($kunjungan->kunjunganObat as $obat) {
            $totalObat += ($obat->obat->harga * $obat->jumlah);
        }

        $totalTagihan = $totalTindakan + $totalObat;

        $this->render('view', compact('kunjungan', 'totalTindakan', 'totalObat', 'totalTagihan'));
    }

    /**
     * Bayar tagihan
     */
    public function actionBayar($id)
    {
        $kunjungan = Kunjungan::model()->with(['kunjunganTindakan.tindakan', 'kunjunganObat.obat'])->findByPk($id);
        if (!$kunjungan) {
            throw new CHttpException(404, 'Kunjungan tidak ditemukan.');
        }

        $pembayaranExist = Pembayaran::model()->find('kunjungan_id=:id', [':id' => $id]);
        if ($pembayaranExist) {
            Yii::app()->user->setFlash('info', 'Tagihan sudah dibayar.');
            $this->redirect(['view', 'id' => $id]);
            return;
        }

        // Hitung total tindakan & obat
        $totalTindakan = 0;
        foreach ($kunjungan->kunjunganTindakan as $tindakan) {
            $totalTindakan += $tindakan->tindakan->biaya;
        }
        $totalObat = 0;
        foreach ($kunjungan->kunjunganObat as $obat) {
            $totalObat += $obat->obat->harga * $obat->jumlah;
        }
        $totalTagihan = $totalTindakan + $totalObat;

        $model = new Pembayaran;

        if (isset($_POST['Pembayaran'])) {
            $model->attributes = $_POST['Pembayaran'];

            // Override supaya sesuai hitungan sistem
            $model->kunjungan_id = $id;
            $model->total_tindakan = $totalTindakan;
            $model->total_obat = $totalObat;
            $model->tanggal_bayar = date('Y-m-d H:i:s');
            $model->kasir_id = Yii::app()->user->getState('pegawai_id');

            // Validasi total_bayar minimal sesuai total tagihan
            if ($model->total_bayar < $totalTagihan) {
                $model->addError('total_bayar', "Total bayar tidak boleh kurang dari total tagihan ({$totalTagihan}).");
            }

            if (!$model->hasErrors() && $model->save()) {
                $kunjungan->status = 'lunas';
                $kunjungan->save(false);

                Yii::app()->user->setFlash('success', 'Pembayaran berhasil disimpan.');
                $this->redirect(['view', 'id' => $id]);
            }
        } else {
            $model->total_bayar = $totalTagihan;
        }

        $this->render('bayar', compact('model', 'kunjungan'));
    }

    public function actionExportPdf($id)
    {
        $model = Pembayaran::model()->with('kunjungan.pasien', 'kasir', 'kunjungan.kunjunganTindakan.tindakan', 'kunjungan.kunjunganObat.obat')->findByPk($id);
        if (!$model) {
            throw new CHttpException(404, 'Pembayaran tidak ditemukan.');
        }

        // Load Dompdf
        Yii::import('application.extensions.dompdf.autoload');
        $dompdf = new \Dompdf\Dompdf();

        // Buat HTML struk pembayaran
        $html = '<h2 style="text-align:center;">Klinik Inova Medika Solusindo</h2>';
        $html .= '<p style="text-align:center;">Metro Indah Mall, Jl. Soekarno-Hatta No.590 Blok I33, Sekejati, Kec. Buahbatu, Kota Bandung, Jawa Barat 40286</p>';
        $html .= '<hr>';

        $html .= '<h3>Struk Pembayaran</h3>';
        $html .= '<p><strong>ID Pembayaran:</strong> ' . $model->id . '<br>';
        $html .= '<strong>Tanggal:</strong> ' . date('d-m-Y H:i', strtotime($model->tanggal_bayar)) . '<br>';
        $html .= '<strong>Pasien:</strong> ' . CHtml::encode($model->kunjungan->pasien->nama) . '<br>';

        $dokterNama = '-';
        if (!empty($model->kunjungan->kunjunganTindakan)) {
            $dokter = $model->kunjungan->kunjunganTindakan[0]->dokter;
            if ($dokter) {
                $dokterNama = CHtml::encode($dokter->nama);
            }
        }
        $html .= '<strong>Dokter:</strong> ' . $dokterNama . '<br>';

        $html .= '<strong>Kasir:</strong> ' . ($model->kasir ? CHtml::encode($model->kasir->nama) : '-') . '</p>';

        // Tabel tindakan
        $html .= '<h4>Rincian Tindakan</h4>';
        $html .= '<table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse: collapse;">';
        $html .= '<thead><tr><th>Nama Tindakan</th><th>Biaya</th></tr></thead><tbody>';
        foreach ($model->kunjungan->kunjunganTindakan as $item) {
            $html .= '<tr>';
            $html .= '<td>' . CHtml::encode($item->tindakan->nama) . '</td>';
            $html .= '<td>Rp ' . number_format($item->tindakan->biaya, 0, ',', '.') . '</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';

        // Tabel obat
        $html .= '<h4>Rincian Obat</h4>';
        $html .= '<table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse: collapse;">';
        $html .= '<thead><tr><th>Nama Obat</th><th>Harga</th><th>Jumlah</th><th>Total</th></tr></thead><tbody>';
        foreach ($model->kunjungan->kunjunganObat as $item) {
            $totalObat = $item->obat->harga * $item->jumlah;
            $html .= '<tr>';
            $html .= '<td>' . CHtml::encode($item->obat->nama) . '</td>';
            $html .= '<td>Rp ' . number_format($item->obat->harga, 0, ',', '.') . '</td>';
            $html .= '<td>' . $item->jumlah . '</td>';
            $html .= '<td>Rp ' . number_format($totalObat, 0, ',', '.') . '</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';

        // Total bayar
        $html .= '<h3>Total Bayar: Rp ' . number_format($model->total_bayar, 0, ',', '.') . '</h3>';

        // Load HTML ke Dompdf
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Output PDF ke browser langsung
        $dompdf->stream('struk_pembayaran_' . $model->id . '.pdf', ['Attachment' => false]);
        Yii::app()->end();
    }

}
