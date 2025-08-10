<?php
$this->pageTitle = 'Data Pembayaran Pasien';
?>

<div class="container mt-4">

    <h2 class="mb-4 text-success fw-bold">
        <i class="bi bi-cash-stack"></i> Data Pembayaran Pasien
    </h2>
    <br>

    <?php if(Yii::app()->user->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= Yii::app()->user->getFlash('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Tombol Tambah -->
    <p>
        <?= CHtml::link('<i class="bi bi-plus-circle"></i> Tambah Pembayaran', ['create'], [
            'class'=>'btn btn-success mb-3',
            'encode'=>false
        ]) ?>
    </p>

    <div class="table-responsive">
        <?php $this->widget('zii.widgets.grid.CGridView', [
            'id'=>'pembayaran-grid',
            'dataProvider'=>$model->search(),
            'filter'=>null,
            'itemsCssClass'=>'table table-striped table-bordered align-middle',
            'summaryText'=>'Menampilkan {start} - {end} dari {count} data',
            'pagerCssClass'=>'pagination justify-content-end',
            'columns'=>[
                [
                    'name'=>'kunjungan_id',
                    'header'=>'Kunjungan',
                    'headerHtmlOptions'=>['class'=>'text-center'],
                    'value'=>'$data->kunjungan ? "Kunjungan #".$data->kunjungan->id : "-"',
                    'htmlOptions'=>['class'=>'text-center', 'style'=>'width:120px;'],
                ],
                [
                    'name'=>'total_tindakan',
                    'header'=>'Total Tindakan',
                    'headerHtmlOptions'=>['class'=>'text-center'],
                    'value'=>'"Rp " . number_format($data->total_tindakan, 0, ",", ".")',
                    'htmlOptions'=>['class'=>'text-end'],
                ],
                [
                    'name'=>'total_obat',
                    'header'=>'Total Obat',
                    'headerHtmlOptions'=>['class'=>'text-center'],
                    'value'=>'"Rp " . number_format($data->total_obat, 0, ",", ".")',
                    'htmlOptions'=>['class'=>'text-end'],
                ],
                [
                    'name'=>'total_bayar',
                    'header'=>'Total Bayar',
                    'headerHtmlOptions'=>['class'=>'text-center'],
                    'value'=>'"Rp " . number_format($data->total_bayar, 0, ",", ".")',
                    'htmlOptions'=>['class'=>'text-end fw-bold'],
                ],
                [
                    'name'=>'tanggal_bayar',
                    'header'=>'Tanggal Bayar',
                    'headerHtmlOptions'=>['class'=>'text-center'],
                    'value'=>'Yii::app()->dateFormatter->format("dd MMM yyyy HH:mm", strtotime($data->tanggal_bayar))',
                    'htmlOptions'=>['class'=>'text-center', 'style'=>'white-space: nowrap;'],
                ],
                [
                    'name'=>'kasir_id',
                    'header'=>'Kasir',
                    'headerHtmlOptions'=>['class'=>'text-center'],
                    'value'=>'$data->kasir ? CHtml::encode($data->kasir->nama) : "-"',
                    'htmlOptions'=>['class'=>'text-center'],
                ],
                [
                    'class'=>'CButtonColumn',
                    'header'=>'Aksi',
                    'template'=>'{view} {update}',
                    'buttons'=>[
                        'view'=>[
                            'label'=>'<i class="bi bi-eye"></i>',
                            'options'=>['class'=>'btn btn-sm btn-info me-1', 'title'=>'Lihat'],
                            'imageUrl'=>false,
                        ],
                        'update'=>[
                            'label'=>'<i class="bi bi-pencil"></i>',
                            'options'=>['class'=>'btn btn-sm btn-warning me-1', 'title'=>'Edit'],
                            'imageUrl'=>false,
                        ],
                    ],
                    'htmlOptions'=>['class'=>'text-center', 'style'=>'width:130px;'],
                    'headerHtmlOptions'=>['class'=>'text-center'],
                ],
            ],
        ]); ?>
    </div>

</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
