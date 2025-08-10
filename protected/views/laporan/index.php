<?php
$this->pageTitle = 'Laporan Klinik';
?>

<style>
    body {
        background-color: #f8f9fa;
    }
    .laporan-title {
        font-weight: 600;
        color: #2e8b57;
    }
    .laporan-card {
        border: none;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        border-radius: 10px;
        overflow: hidden;
        background: white;
    }
    .laporan-header {
        background-color: #2e8b57;
        color: white;
        padding: 14px 18px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 15px;
    }
    .laporan-table th {
        background-color: #e9f5f0;
        color: #2e8b57;
        border: none;
        font-weight: 600;
    }
    .laporan-table td {
        vertical-align: middle;
    }
    .btn-export {
        background-color: #2e8b57;
        color: white;
        border: none;
    }
    .btn-export:hover {
        background-color: #256f47;
        color: white;
    }
</style>

<div class="container mt-4">
    <h2 class="mb-4 text-center laporan-title">📋 Laporan Klinik</h2>

    <div class="text-center mb-4">
        <?php echo CHtml::link('⬇ Export PDF', ['laporan/exportPdf'], ['class'=>'btn btn-export']); ?>
    </div>
    <br>
    <!-- Jumlah Kunjungan Pasien -->
    <div class="card laporan-card mb-4">
        <div class="laporan-header">
            <i class="fas fa-users"></i> Jumlah Kunjungan Pasien (6 Bulan Terakhir)
        </div>
        <div class="card-body p-0">
            <table class="table table-hover laporan-table m-0">
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>Jumlah Kunjungan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kunjunganData as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['bulan']) ?></td>
                            <td><?= intval($row['jumlah']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Jenis Tindakan Terbanyak -->
    <div class="card laporan-card mb-4">
        <div class="laporan-header">
            <i class="fas fa-stethoscope"></i> Jenis Tindakan Terbanyak (Top 5)
        </div>
        <div class="card-body p-0">
            <table class="table table-hover laporan-table m-0">
                <thead>
                    <tr>
                        <th>Tindakan</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tindakanData as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= intval($row['jumlah']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Obat Paling Sering Diresepkan -->
    <div class="card laporan-card mb-4">
        <div class="laporan-header">
            <i class="fas fa-pills"></i> Obat Paling Sering Diresepkan (Top 5)
        </div>
        <div class="card-body p-0">
            <table class="table table-hover laporan-table m-0">
                <thead>
                    <tr>
                        <th>Obat</th>
                        <th>Total Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($obatData as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= intval($row['total_jumlah']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
