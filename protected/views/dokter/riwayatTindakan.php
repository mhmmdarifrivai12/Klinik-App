<?php
/* @var $this DokterController */
/* @var $riwayat KunjunganTindakan[] */

?>

    <h3 class="mb-4 text-success fw-semibold">
        Riwayat Tindakan Dokter 
    </h3>
<?php if(Yii::app()->user->hasFlash('success')): ?>
    <div class="alert alert-success">
        <?php echo Yii::app()->user->getFlash('success'); ?>
    </div>
<?php endif; ?>

<?php if(Yii::app()->user->hasFlash('error')): ?>
    <div class="alert alert-danger">
        <?php echo Yii::app()->user->getFlash('error'); ?>
    </div>
<?php endif; ?>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No.</th>
            <th>Pasien</th>
            <th>Tanggal Kunjungan</th>
            <th>Jenis Kunjungan</th>
            <th>Nama Tindakan</th>
            <th>Dokter</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!empty($riwayat)): ?>
        <?php $no = 1; foreach ($riwayat as $item): ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo CHtml::encode($item->kunjungan->pasien->nama); ?></td>
            <td><?php echo date('d-m-Y H:i', strtotime($item->kunjungan->tanggal_kunjungan)); ?></td>
            <td><?php echo CHtml::encode($item->kunjungan->jenis_kunjungan); ?></td>
            <td><?php echo CHtml::encode($item->tindakan->nama); ?></td>
            <td><?php echo CHtml::encode($item->dokter->nama); ?></td>
            <td>
                <?php
                echo CHtml::link('View Detail', ['dokter/viewTindakan', 'id' => $item->id], [
                    'class' => 'btn btn-primary btn-sm',
                ]);
                echo ' ';
                echo CHtml::link('Delete', ['dokter/deleteTindakan', 'id' => $item->id], [
                    'class' => 'btn btn-danger btn-sm',
                    'onclick' => 'return confirm("Yakin ingin menghapus tindakan ini?");',
                ]);
                ?>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="7" class="text-center">Tidak ada riwayat tindakan.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
