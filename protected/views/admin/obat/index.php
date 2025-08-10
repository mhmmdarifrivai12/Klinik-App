<?php
/* @var $this ObatController */
/* @var $model Obat */

$this->pageTitle = 'Data Obat';
?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-success fw-bold">
            <i class="bi bi-capsule"></i> Data Obat
        </h2>
        <br>
        <?php echo CHtml::link('<i class="bi bi-plus-circle"></i> Tambah Obat', ['create'], ['class'=>'btn btn-success']); ?>
    </div>
    <br>
    <?php if(Yii::app()->user->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= Yii::app()->user->getFlash('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php $this->widget('zii.widgets.grid.CGridView', [
        'id'=>'obat-grid',
        'dataProvider'=>$model->search(),
        'filter'=>null,  // Nonaktifkan filter/search
        'itemsCssClass'=>'table table-striped table-bordered align-middle',
        'htmlOptions' => ['class' => 'table-responsive'],
        'columns'=>[
            [
                'name' => 'id',
                'headerHtmlOptions' => ['style' => 'width:60px; text-align:center;'],
                'htmlOptions' => ['style' => 'text-align:center;'],
            ],
            [
                'name' => 'kode',
                'headerHtmlOptions' => ['style' => 'text-align:center;'],
                'htmlOptions' => ['style' => 'text-align:left;'],
            ],
            [
                'name' => 'nama',
                'headerHtmlOptions' => ['style' => 'text-align:center;'],
                'htmlOptions' => ['style' => 'text-align:left;'],
            ],
            [
                'name' => 'harga',
                'value' => '"Rp " . number_format($data->harga, 2, ",", ".")',
                'filter' => false,
                'headerHtmlOptions' => ['style' => 'text-align:center;'],
                'htmlOptions' => ['style' => 'text-align:left;'],
            ],
            [
                'name' => 'stok',
                'headerHtmlOptions' => ['style' => 'text-align:center;'],
                'htmlOptions' => ['style' => 'text-align:center;'],
            ],
            [
                'header' => 'Aksi',
                'type' => 'raw',
                'headerHtmlOptions' => ['style' => 'width:120px; text-align:center;'],
                'htmlOptions' => ['style' => 'text-align:center;'],
                'value' => function($data) {
                    $updateUrl = Yii::app()->createUrl('obat/update', ['id' => $data->id]);
                    $deleteUrl = Yii::app()->createUrl('obat/delete', ['id' => $data->id]);
                    return '
                        <a href="'. $updateUrl .'" class="btn btn-sm btn-warning me-1" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="'. $deleteUrl .'" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm(\'Anda yakin ingin menghapus data ini?\');">
                            <i class="bi bi-trash"></i>
                        </a>
                    ';
                },
            ],
        ],
    ]); ?>

</div>

<!-- Bootstrap Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
