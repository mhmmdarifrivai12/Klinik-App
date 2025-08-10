<?php
/* @var $this PendaftaranController */
/* @var $kunjungan Kunjungan */
/* @var $nomor_antrian int */

$this->pageTitle = "Antrian Berhasil";

?>

<div class="container mt-4">
    <h2>Nomor Antrian Anda</h2>
    <div class="alert alert-success">
        <p>Pasien: <strong><?php echo CHtml::encode($kunjungan->pasien->nama); ?></strong></p>
        <p>Nomor Antrian: <strong><?php echo $nomor_antrian; ?></strong></p>
        <p>Tanggal Kunjungan: <?php echo Yii::app()->dateFormatter->format('dd MMM yyyy HH:mm', strtotime($kunjungan->tanggal_kunjungan)); ?></p>
        <p>Silakan tunggu panggilan petugas/ dokter.</p>
    </div>
    <a href="<?php echo $this->createUrl('dashboard'); ?>" class="btn btn-primary">Kembali ke Dashboard</a>
</div>
