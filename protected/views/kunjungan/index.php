<?php
$this->pageTitle = 'Daftar Kunjungan';
?>

<div class="container mt-4">

    <!-- Card -->
    <div class="card shadow border-0">
    <h2 class="mb-4 text-success fw-bold">
        <i class="bi bi-journal-medical"></i> Daftar Kunjungan
    </h2>
        <div class="card-body">

            <!-- Tombol Tambah -->
            <div class="mb-3">
                <?= CHtml::link('<i class="bi bi-plus-lg"></i> Tambah Kunjungan', ['create'], [
                    'class'=>'btn btn-success fw-semibold',
                    'encode'=>false
                ]) ?>
            </div>

            <!-- Tabel -->
            <div class="table-responsive">
                <?php $this->widget('zii.widgets.grid.CGridView', [
                    'id'=>'kunjungan-grid',
                    'dataProvider'=>$model->search(),
                    'filter'=>null,
                    'itemsCssClass'=>'table table-striped table-bordered align-middle',
                    'summaryText'=>'Menampilkan {start} - {end} dari {count} data',
                    'pagerCssClass'=>'pagination justify-content-end',
                    'columns'=>[
                        [
                            'name'=>'pasien_id',
                            'header'=>'Nama Pasien',
                            'headerHtmlOptions'=>['class'=>'text-center', 'style'=>'width:180px;'],
                            'value'=>'$data->pasien ? CHtml::encode($data->pasien->nama) : "-"',
                            'htmlOptions'=>['class'=>'text-start'],
                        ],
                        [
                            'name'=>'tanggal_kunjungan',
                            'header'=>'Tanggal Kunjungan',
                            'headerHtmlOptions'=>['class'=>'text-center', 'style'=>'width:140px;'],
                            'value'=>'Yii::app()->dateFormatter->format("dd MMM yyyy HH:mm", strtotime($data->tanggal_kunjungan))',
                            'htmlOptions'=>['class'=>'text-center', 'style'=>'white-space: nowrap;'],
                        ],
                        [
                            'name'=>'jenis_kunjungan',
                            'header'=>'Jenis Kunjungan',
                            'headerHtmlOptions'=>['class'=>'text-center', 'style'=>'width:130px;'],
                            'htmlOptions'=>['class'=>'text-center'],
                        ],
                        [
                            'name'=>'status',
                            'header'=>'Status',
                            'headerHtmlOptions'=>['class'=>'text-center', 'style'=>'width:100px;'],
                            'htmlOptions'=>['class'=>'text-center'],
                        ],
                        [
                            'class'=>'CButtonColumn',
                            'template'=>'{view} {update} {delete}',
                            'buttons'=>[
                                'view'=>[
                                    'label'=>'<i class="bi bi-eye"></i>',
                                    'options'=>['class'=>'btn btn-info btn-sm me-1', 'title'=>'Lihat'],
                                    'imageUrl'=>false,
                                ],
                                'update'=>[
                                    'label'=>'<i class="bi bi-pencil"></i>',
                                    'options'=>['class'=>'btn btn-warning btn-sm me-1', 'title'=>'Edit'],
                                    'imageUrl'=>false,
                                ],
                                'delete'=>[
                                    'label'=>'<i class="bi bi-trash"></i>',
                                    'options'=>[
                                        'class'=>'btn btn-danger btn-sm',
                                        'title'=>'Hapus',
                                        'onclick'=>"return confirm('Yakin ingin menghapus data ini?');",
                                    ],
                                    'imageUrl'=>false,
                                ],
                            ],
                            'htmlOptions'=>['style'=>'width:150px;', 'class'=>'text-center'],
                            'headerHtmlOptions'=>['class'=>'text-center'],
                        ],
                    ],
                ]); ?>
            </div>

        </div>
    </div>

</div>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
