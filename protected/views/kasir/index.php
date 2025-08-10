<?php
/* @var $this KasirController */
/* @var $dataProvider CActiveDataProvider */

$this->pageTitle = "Daftar Tagihan Pasien";
?>

<div class="container my-4">

    <div class="d-flex align-items-center mb-4">
        <i class="bi bi-receipt text-primary fs-2 me-3"></i>
        <h1 class="h3 fw-bold mb-0"><?= CHtml::encode($this->pageTitle) ?></h1>
    </div>

    <?php if (Yii::app()->user->hasFlash('success')): ?>
        <div class="alert alert-success"><?= Yii::app()->user->getFlash('success') ?></div>
    <?php endif; ?>

    <?php if (Yii::app()->user->hasFlash('info')): ?>
        <div class="alert alert-info"><?= Yii::app()->user->getFlash('info') ?></div>
    <?php endif; ?>

    <?php
    $this->widget('zii.widgets.grid.CGridView', [
        'dataProvider' => $dataProvider,
        'itemsCssClass' => 'table table-bordered table-striped table-hover',
        'columns' => [
            'id',
            [
                'name' => 'pasien',
                'header' => 'Nama Pasien',
                'value' => function($data) {
                    return $data->pasien ? CHtml::encode($data->pasien->nama) : '-';
                },
            ],
            [
                'name' => 'tanggal_kunjungan',
                'header' => 'Tanggal Kunjungan',
                'value' => function($data) {
                    return Yii::app()->dateFormatter->format('dd MMM yyyy', strtotime($data->tanggal_kunjungan));
                },
            ],
            'jenis_kunjungan',
            [
                'header' => 'Aksi',
                'class' => 'CButtonColumn',
                'template' => '{view} {bayar}',
                'buttons' => [
                    'view' => [
                        'label' => '<i class="bi bi-eye"></i> Lihat Detail',
                        'url' => function($data) {
                            return Yii::app()->createUrl('kasir/view', ['id' => $data->id]);
                        },
                        'options' => ['class' => 'btn btn-info btn-sm me-1', 'title' => 'Lihat Detail'],
                        'imageUrl' => false,
                    ],
                    'bayar' => [
                        'label' => '<i class="bi bi-cash-stack"></i> Bayar',
                        'url' => function($data) {
                            return Yii::app()->createUrl('kasir/bayar', ['id' => $data->id]);
                        },
                        'options' => ['class' => 'btn btn-success btn-sm', 'title' => 'Bayar Tagihan'],
                        'imageUrl' => false,
                    ],
                ],
                'htmlOptions' => ['style' => 'white-space: nowrap;'],
            ],
        ],
        'pagerCssClass' => 'mt-3',
        'pager' => [
            'htmlOptions' => ['class' => 'pagination justify-content-center'],
            'header' => '',
            'maxButtonCount' => 5,
            'selectedPageCssClass' => 'active',
            'hiddenPageCssClass' => 'disabled',
            'cssFile' => false,
        ],
        'summaryCssClass' => 'text-muted small',
    ]);
    ?>

</div>

<!-- Pastikan Bootstrap CSS & Bootstrap Icons sudah disertakan di layout -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
