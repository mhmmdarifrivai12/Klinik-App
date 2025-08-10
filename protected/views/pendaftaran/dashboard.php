<?php
/* @var $this PendaftaranController */
/* @var $models Pasien[] */
/* @var $pages CPagination */

$this->pageTitle = 'Data Pasien';
?>

<div class="container mt-4">

    <h2 class="text-success fw-bold mb-4">
        <i class="bi bi-people"></i> Data Pasien
    </h2>
    <br>

    <?php if (Yii::app()->user->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= Yii::app()->user->getFlash('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (Yii::app()->user->hasFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= Yii::app()->user->getFlash('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <p>
        <a href="<?= $this->createUrl('create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Pasien Baru
        </a>
    </p>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th style="width: 40px;">#</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>No HP</th>
                    <th>Wilayah</th>
                    <th style="width: 250px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($models)): ?>
                    <?php foreach ($models as $i => $pasien): ?>
                        <tr>
                            <td class="text-center"><?= $i + 1 ?></td>
                            <td><?= CHtml::encode($pasien->kode) ?></td>
                            <td><?= CHtml::encode($pasien->nama) ?></td>
                            <td><?= CHtml::encode(Yii::app()->dateFormatter->format('dd MMM yyyy', strtotime($pasien->tanggal_lahir))) ?></td>
                            <td class="text-center"><?= $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                            <td><?= CHtml::encode($pasien->no_hp) ?></td>
                            <td><?= CHtml::encode($pasien->wilayah ? $pasien->wilayah->nama : '-') ?></td>
                            <td class="text-center">
                                <a href="<?= $this->createUrl('view', ['id' => $pasien->id]) ?>" class="btn btn-sm btn-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= $this->createUrl('update', ['id' => $pasien->id]) ?>" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= $this->createUrl('delete', ['id' => $pasien->id]) ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus pasien ini?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                                <a href="<?= $this->createUrl('ambilAntrian', ['pasien_id' => $pasien->id]) ?>" class="btn btn-sm btn-success" title="Ambil Antrian Lagi" onclick="return confirm('Ambil antrian baru untuk pasien ini?');">
                                    <i class="bi bi-plus-lg"></i> Antrian Ulang
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">Data pasien belum tersedia.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php
    $this->widget('CLinkPager', [
        'pages' => $pages,
        'header' => false,
        'htmlOptions' => ['class' => 'pagination justify-content-center'],
        'selectedPageCssClass' => 'active',
        'hiddenPageCssClass' => 'disabled',
    ]);
    ?>

</div>

<!-- Bootstrap Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
