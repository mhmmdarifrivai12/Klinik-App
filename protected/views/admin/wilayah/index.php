<?php
/* @var $this WilayahController */
/* @var $model Wilayah */

$this->pageTitle = 'Data Wilayah';
?>



<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">
            <i class="bi bi-geo-alt-fill"></i> Data Wilayah
        </h2>
        <?php echo CHtml::link('<i class="bi bi-plus-circle"></i> Tambah Wilayah', ['create'], ['class'=>'btn btn-success']); ?>
    </div>
<br>
    <?php if(Yii::app()->user->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= Yii::app()->user->getFlash('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php $this->widget('zii.widgets.grid.CGridView', [
        'id'=>'wilayah-grid',
        'dataProvider'=>$model->search(),
        'filter'=>null,
        'itemsCssClass'=>'table table-bordered align-middle',
        'htmlOptions' => ['class' => 'table-responsive'],
        'columns'=>[
            [
                'name' => 'id',
                'headerHtmlOptions' => ['style' => 'width:60px; text-align:center;'],
                'htmlOptions' => ['style' => 'text-align:center;'],
            ],
            [
                'name' => 'nama',
                'headerHtmlOptions' => ['style' => 'text-align:center;'],
                'htmlOptions' => ['style' => 'text-align:left;'],
            ],
            [
                'header' => 'Aksi',
                'type' => 'raw',
                'headerHtmlOptions' => ['style' => 'width:120px; text-align:center;'],
                'htmlOptions' => ['style' => 'text-align:center;'],
                'value' => function($data) {
                    $updateUrl = Yii::app()->createUrl('wilayah/update', ['id' => $data->id]);
                    $deleteUrl = Yii::app()->createUrl('wilayah/delete', ['id' => $data->id]);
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

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
