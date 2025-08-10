<div class="panel panel-default">
    <div class="panel-heading">
        <strong><?php echo CHtml::encode($data->pasien->nama); ?></strong> (<?php echo date('d M Y H:i', strtotime($data->tanggal_kunjungan)); ?>)
        <span class="pull-right">
            <?php echo CHtml::link('Input Tindakan & Obat', ['dokter/update', 'id'=>$data->id], ['class'=>'btn btn-xs btn-primary']); ?>
        </span>
    </div>
    <div class="panel-body">
        Jenis Kunjungan: <?php echo CHtml::encode($data->jenis_kunjungan); ?><br>
        Status: <?php echo CHtml::encode($data->status); ?>
    </div>
</div>
