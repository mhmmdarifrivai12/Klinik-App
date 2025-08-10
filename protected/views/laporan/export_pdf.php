<?php
$this->pageTitle = 'Laporan Klinik';
?>

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f8f9fa;
        font-size: 14px;
    }
    h2 {
        text-align: center;
        color: #2e8b57;
        margin-bottom: 30px;
    }
    h3 {
        background-color: #2e8b57;
        color: white;
        padding: 8px 12px;
        margin-top: 30px;
        border-radius: 5px 5px 0 0;
        font-size: 16px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 25px;
        background: white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    th, td {
        padding: 8px 12px;
        border: 1px solid #ddd;
    }
    th {
        background-color: #e6f2ec;
        color: #2e8b57;
        text-align: left;
    }
    td {
        vertical-align: middle;
    }
    td.num {
        text-align: right;
    }
</style>

<h2>📋 Laporan Klinik</h2>

<h3>Jumlah Kunjungan Pasien (6 Bulan Terakhir)</h3>
<table>
    <thead>
        <tr>
            <th>Bulan</th>
            <th>Jumlah Kunjungan</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($kunjunganData as $row): ?>
            <tr>
                <td><?php echo CHtml::encode($row['bulan']); ?></td>
                <td class="num"><?php echo CHtml::encode($row['jumlah']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3>Jenis Tindakan Terbanyak (Top 5)</h3>
<table>
    <thead>
        <tr>
            <th>Nama Tindakan</th>
            <th>Jumlah</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($tindakanData as $row): ?>
            <tr>
                <td><?php echo CHtml::encode($row['nama']); ?></td>
                <td class="num"><?php echo CHtml::encode($row['jumlah']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3>Obat Paling Sering Diresepkan (Top 5)</h3>
<table>
    <thead>
        <tr>
            <th>Nama Obat</th>
            <th>Total Jumlah</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($obatData as $row): ?>
            <tr>
                <td><?php echo CHtml::encode($row['nama']); ?></td>
                <td class="num"><?php echo CHtml::encode($row['total_jumlah']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
