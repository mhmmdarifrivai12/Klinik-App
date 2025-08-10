<?php
$this->pageTitle = 'Detail Pembayaran #' . $model->id;
?>

<div class="container mt-3">
    <h2>Detail Pembayaran #<?php echo $model->id; ?></h2>

    <table class="table table-bordered table-striped">
        <tr>
            <th>ID</th>
            <td><?php echo $model->id; ?></td>
        </tr>
        <tr>
            <th>Pasien</th>
            <td>
                <?php 
                if ($model->kunjungan && $model->kunjungan->pasien) {
                    echo CHtml::encode($model->kunjungan->pasien->nama);
                } else {
                    echo '-';
                }
                ?>
            </td>
        </tr>
        <tr>
            <th>Total Tindakan</th>
            <td><?php echo number_format($model->total_tindakan, 2, ',', '.'); ?></td>
        </tr>
        <tr>
            <th>Total Obat</th>
            <td><?php echo number_format($model->total_obat, 2, ',', '.'); ?></td>
        </tr>
        <tr>
            <th>Total Bayar</th>
            <td><?php echo number_format($model->total_bayar, 2, ',', '.'); ?></td>
        </tr>
        <tr>
            <th>Tanggal Bayar</th>
            <td><?php echo date('d-m-Y H:i', strtotime($model->tanggal_bayar)); ?></td>
        </tr>
        <tr>
            <th>Kasir</th>
            <td><?php echo $model->kasir ? CHtml::encode($model->kasir->nama) : '-'; ?></td>
        </tr>
    </table>

    <div class="mb-3">
        <?php 
            echo CHtml::link('Kembali ke Daftar', ['index'], ['class' => 'btn btn-secondary']);
            echo ' ';
            echo CHtml::link('Export PDF', ['kasir/exportPdf', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'target' => '_blank',
                'title' => 'Export ke PDF'
            ]);
        ?>
    </div>
    
</div>
