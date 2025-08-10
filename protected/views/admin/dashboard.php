<?php
/* @var $this AdminController */
/* @var $kunjunganLabels array */
/* @var $kunjunganValues array */
/* @var $tindakanLabels array */
/* @var $tindakanValues array */
/* @var $obatLabels array */
/* @var $obatValues array */

$this->pageTitle = "Dashboard Admin Klinik";

?>

<div class="container my-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold" style="color:#2e8b57;">
            <i class="bi bi-speedometer2"></i> Dashboard Klinik
        </h1>
        <small class="text-muted fst-italic">
            Halo, <strong><?= CHtml::encode(Yii::app()->user->name); ?></strong>
        </small>
    </div>

    <!-- Cards Summary -->
    <div class="row mb-5">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 h-100" style="border-top:4px solid #2e8b57;">
                <div class="card-body">
                    <h5 class="card-title" style="color:#2e8b57;">Kunjungan 7 Hari Terakhir</h5>
                    <p class="card-text fs-2 fw-bold text-secondary"><?= array_sum($kunjunganValues); ?></p>
                    <p class="text-muted small">Total pasien yang berkunjung selama seminggu terakhir.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 h-100" style="border-top:4px solid #ff9800;">
                <div class="card-body">
                    <h5 class="card-title" style="color:#ff9800;">Jenis Tindakan Terbanyak</h5>
                    <p class="card-text fs-3 fw-semibold text-secondary">
                        <?= !empty($tindakanLabels) ? CHtml::encode($tindakanLabels[0]) : '-' ?>
                    </p>
                    <p class="text-muted small">Tindakan yang paling sering dilakukan.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 h-100" style="border-top:4px solid #4caf50;">
                <div class="card-body">
                    <h5 class="card-title" style="color:#4caf50;">Obat Terfavorit</h5>
                    <p class="card-text fs-3 fw-semibold text-secondary">
                        <?= !empty($obatLabels) ? CHtml::encode($obatLabels[0]) : '-' ?>
                    </p>
                    <p class="text-muted small">Obat yang paling sering diresepkan.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <h4 class="display-5 fw-bold" style="color:#2e8b57;">
                    <i class="bi bi-graph-up"></i> Grafik Kunjungan Pasien
                </h4>
                <div class="card-body">
                    <canvas id="chartKunjungan"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <h4 class="display-5 fw-bold" style="color:#2e8b57;">
                    <i class="bi bi-bar-chart"></i> Jenis Tindakan Terbanyak
                </h4>
                <div class="card-body">
                    <canvas id="chartTindakan"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mt-4">
            <div class="card shadow-sm">
                <h4 class="display-5 fw-bold" style="color:#2e8b57;">
                    <i class="bi bi-capsule-pill"></i> Obat Paling Sering Diresepkan
                </h4>
                <div class="card-body">
                    <canvas id="chartObat"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const colorPrimary = '#2e8b57';

    // Grafik Jumlah Kunjungan
    new Chart(document.getElementById('chartKunjungan').getContext('2d'), {
        type: 'line',
        data: {
            labels: <?= json_encode($kunjunganLabels) ?>,
            datasets: [{
                label: 'Jumlah Kunjungan',
                data: <?= json_encode($kunjunganValues) ?>,
                backgroundColor: colorPrimary + '33',
                borderColor: colorPrimary,
                borderWidth: 3,
                fill: true,
                tension: 0.25,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    // Grafik Tindakan Terbanyak
    new Chart(document.getElementById('chartTindakan').getContext('2d'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($tindakanLabels) ?>,
            datasets: [{
                label: 'Jumlah',
                data: <?= json_encode($tindakanValues) ?>,
                backgroundColor: '#ff9800b3',
                borderColor: '#ff9800',
                borderWidth: 1
            }]
        },
        options: { indexAxis: 'y', responsive: true, scales: { x: { beginAtZero: true } } }
    });

    // Grafik Obat Terfavorit
    new Chart(document.getElementById('chartObat').getContext('2d'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($obatLabels) ?>,
            datasets: [{
                label: 'Jumlah Obat',
                data: <?= json_encode($obatValues) ?>,
                backgroundColor: '#4caf50b3',
                borderColor: '#4caf50',
                borderWidth: 1
            }]
        },
        options: { indexAxis: 'y', responsive: true, scales: { x: { beginAtZero: true } } }
    });
</script>