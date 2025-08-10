<?php
$this->pageTitle = "Detail Kunjungan #{$model->id}";
?>

<div class="container mt-3">
    <h2>Detail Kunjungan</h2>

    <table class="table table-bordered">
        <tr><th>ID</th><td><?= CHtml::encode($model->id) ?></td></tr>
        <tr><th>Pasien</th><td><?= CHtml::encode($model->pasien->nama) ?></td></tr>
        <tr><th>Tanggal Kunjungan</th><td><?= CHtml::encode($model->tanggal_kunjungan) ?></td></tr>
        <tr><th>Jenis Kunjungan</th><td><?= CHtml::encode($model->jenis_kunjungan) ?></td></tr>
        <tr><th>Status</th><td><?= CHtml::encode($model->status) ?></td></tr>
    </table>

    <?= CHtml::link('Kembali', ['index'], ['class'=>'btn btn-secondary']) ?>
</div>
