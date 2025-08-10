<?php
/* @var $this DokterController */
/* @var $model KunjunganTindakan */

$this->pageTitle = 'Detail Tindakan #'.$model->id;
?>

<h1>Detail Tindakan</h1>

<table class="table table-bordered">
    <tr>
        <th>ID Tindakan</th>
        <td><?php echo $model->id; ?></td>
    </tr>
    <tr>
        <th>Pasien</th>
        <td><?php echo CHtml::encode($model->kunjungan->pasien->nama); ?></td>
    </tr>
    <tr>
        <th>Tanggal Kunjungan</th>
        <td><?php echo CHtml::encode($model->kunjungan->tanggal_kunjungan); ?></td>
    </tr>
    <tr>
        <th>Jenis Kunjungan</th>
        <td><?php echo CHtml::encode($model->kunjungan->jenis_kunjungan); ?></td>
    </tr>
    <tr>
        <th>Nama Tindakan</th>
        <td><?php echo CHtml::encode($model->tindakan->nama); ?></td>
    </tr>
    <tr>
        <th>Dokter</th>
        <td><?php echo CHtml::encode($model->dokter->nama); ?></td>
    </tr>
</table>


<?php echo CHtml::link('Kembali', array('dokter/riwayatTindakan'), ['class'=>'btn btn-primary']); ?>
