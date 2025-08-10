<?php
$this->pageTitle = "Detail Pasien - " . CHtml::encode($model->nama);
?>

<div class="container mt-4">

    <h2 class="mb-4 text-primary fw-bold">
        <i class="bi bi-person-lines-fill"></i> Detail Pasien
    </h2>
    <br>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <tbody>
                <tr>
                    <th style="width: 200px;">Kode</th>
                    <td><?= CHtml::encode($model->kode) ?></td>
                </tr>
                <tr>
                    <th>Nama</th>
                    <td><?= CHtml::encode($model->nama) ?></td>
                </tr>
                <tr>
                    <th>Tanggal Lahir</th>
                    <td><?= CHtml::encode(Yii::app()->dateFormatter->format('dd MMM yyyy', strtotime($model->tanggal_lahir))) ?></td>
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td><?= $model->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td><?= CHtml::encode($model->alamat) ?></td>
                </tr>
                <tr>
                    <th>Wilayah</th>
                    <td><?= CHtml::encode($model->wilayah ? $model->wilayah->nama : '-') ?></td>
                </tr>
                <tr>
                    <th>No HP</th>
                    <td><?= CHtml::encode($model->no_hp) ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <p>
        <?= CHtml::link('<i class="bi bi-arrow-left"></i> Kembali ke Dashboard', ['pendaftaran/dashboard'], ['class'=>'btn btn-secondary']) ?>
    </p>

</div>

<!-- Bootstrap Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
