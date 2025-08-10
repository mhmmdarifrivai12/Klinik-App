<?php

require_once(Yii::getPathOfAlias('application.vendors.dompdf') . DIRECTORY_SEPARATOR . 'autoload.php');
use Dompdf\Dompdf;

class LaporanController extends Controller
{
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

    public function actionIndex()
    {
        // Data kunjungan per bulan (6 bulan terakhir)
        $sqlKunjungan = "
            SELECT to_char(tanggal_kunjungan, 'YYYY-MM') as bulan, COUNT(*) as jumlah
            FROM kunjungan
            WHERE tanggal_kunjungan >= (CURRENT_DATE - INTERVAL '6 months')
            GROUP BY bulan
            ORDER BY bulan
        ";
        $kunjunganData = Yii::app()->db->createCommand($sqlKunjungan)->queryAll();

        // Data jenis tindakan terbanyak (top 5)
        $sqlTindakan = "
            SELECT t.nama, COUNT(kt.id) as jumlah
            FROM kunjungan_tindakan kt
            JOIN tindakan t ON kt.tindakan_id = t.id
            GROUP BY t.nama
            ORDER BY jumlah DESC
            LIMIT 5
        ";
        $tindakanData = Yii::app()->db->createCommand($sqlTindakan)->queryAll();

        // Data obat paling sering diresepkan (top 5)
        $sqlObat = "
            SELECT o.nama, SUM(ko.jumlah) as total_jumlah
            FROM kunjungan_obat ko
            JOIN obat o ON ko.obat_id = o.id
            GROUP BY o.nama
            ORDER BY total_jumlah DESC
            LIMIT 5
        ";
        $obatData = Yii::app()->db->createCommand($sqlObat)->queryAll();

        $this->render('index', [
            'kunjunganData' => $kunjunganData,
            'tindakanData' => $tindakanData,
            'obatData' => $obatData,
        ]);
    }

public function actionExportPdf()
    {
        // Ambil data laporan
        $sqlKunjungan = "
            SELECT to_char(tanggal_kunjungan, 'YYYY-MM') as bulan, COUNT(*) as jumlah
            FROM kunjungan
            WHERE tanggal_kunjungan >= (CURRENT_DATE - INTERVAL '6 months')
            GROUP BY bulan
            ORDER BY bulan
        ";
        $kunjunganData = Yii::app()->db->createCommand($sqlKunjungan)->queryAll();

        $sqlTindakan = "
            SELECT t.nama, COUNT(kt.id) as jumlah
            FROM kunjungan_tindakan kt
            JOIN tindakan t ON kt.tindakan_id = t.id
            GROUP BY t.nama
            ORDER BY jumlah DESC
            LIMIT 5
        ";
        $tindakanData = Yii::app()->db->createCommand($sqlTindakan)->queryAll();

        $sqlObat = "
            SELECT o.nama, SUM(ko.jumlah) as total_jumlah
            FROM kunjungan_obat ko
            JOIN obat o ON ko.obat_id = o.id
            GROUP BY o.nama
            ORDER BY total_jumlah DESC
            LIMIT 5
        ";
        $obatData = Yii::app()->db->createCommand($sqlObat)->queryAll();

        // Buat instance Dompdf
        $dompdf = new Dompdf();

        // Render view partial sebagai HTML string (buat file views/laporan/export_pdf.php)
        $html = $this->renderPartial('export_pdf', [
            'kunjunganData' => $kunjunganData,
            'tindakanData' => $tindakanData,
            'obatData' => $obatData,
        ], true);

        // Load HTML ke Dompdf
        $dompdf->loadHtml($html);

        // Setting ukuran kertas dan orientasi
        $dompdf->setPaper('A4', 'portrait');

        // Render PDF
        $dompdf->render();

        // Output ke browser, Attachment=0 supaya langsung ditampilkan (bukan di-download)
        $dompdf->stream('laporan_klinik_' . date('Ymd') . '.pdf', ['Attachment' => 0]);
    }
}
