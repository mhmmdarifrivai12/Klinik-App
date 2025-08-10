<?php
class AdminController extends Controller
{
    public $layout='//layouts/main'; // pakai layout default

public function actionDashboard()
{
    // 1. Jumlah kunjungan pasien per hari (7 hari terakhir)
    $connection = Yii::app()->db;

    $kunjunganQuery = "
        SELECT to_char(tanggal_kunjungan::date, 'YYYY-MM-DD') as tanggal, COUNT(*) as total
        FROM kunjungan
        WHERE tanggal_kunjungan >= CURRENT_DATE - INTERVAL '6 days'
        GROUP BY tanggal
        ORDER BY tanggal ASC
    ";
    $kunjunganData = $connection->createCommand($kunjunganQuery)->queryAll();

    // Format data supaya 7 hari selalu tampil meski 0 kunjungan
    $labels = [];
    $values = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $labels[] = $date;
        // cari total untuk tanggal ini
        $found = false;
        foreach ($kunjunganData as $row) {
            if ($row['tanggal'] == $date) {
                $values[] = (int)$row['total'];
                $found = true;
                break;
            }
        }
        if (!$found) {
            $values[] = 0;
        }
    }

    // 2. Jenis tindakan terbanyak (top 5)
    $tindakanQuery = "
        SELECT t.nama, COUNT(kt.id) as total
        FROM kunjungan_tindakan kt
        JOIN tindakan t ON kt.tindakan_id = t.id
        GROUP BY t.nama
        ORDER BY total DESC
        LIMIT 5
    ";
    $tindakanData = $connection->createCommand($tindakanQuery)->queryAll();

    $tindakanLabels = [];
    $tindakanValues = [];
    foreach ($tindakanData as $row) {
        $tindakanLabels[] = $row['nama'];
        $tindakanValues[] = (int)$row['total'];
    }

    // 3. Obat yang paling sering diresepkan (top 5)
    $obatQuery = "
        SELECT o.nama, SUM(ko.jumlah) as total
        FROM kunjungan_obat ko
        JOIN obat o ON ko.obat_id = o.id
        GROUP BY o.nama
        ORDER BY total DESC
        LIMIT 5
    ";
    $obatData = $connection->createCommand($obatQuery)->queryAll();

    $obatLabels = [];
    $obatValues = [];
    foreach ($obatData as $row) {
        $obatLabels[] = $row['nama'];
        $obatValues[] = (int)$row['total'];
    }

    $this->render('dashboard', [
        'kunjunganLabels' => $labels,
        'kunjunganValues' => $values,
        'tindakanLabels' => $tindakanLabels,
        'tindakanValues' => $tindakanValues,
        'obatLabels' => $obatLabels,
        'obatValues' => $obatValues,
    ]);
}

}
