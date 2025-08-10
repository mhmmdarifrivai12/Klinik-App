<?php
/* @var $this DokterController */
/* @var $kunjungan Kunjungan|null */
/* @var $dataProvider CActiveDataProvider */

if ($kunjungan !== null) {
    $pageTitle = "Input Tindakan untuk Pasien: " . CHtml::encode($kunjungan->pasien->nama);
} else {
    $pageTitle = "Daftar Kunjungan Pasien";
}
$this->pageTitle = $pageTitle;
?>

<div class="container mt-4">

    <h3 class="mb-4 text-success fw-semibold">
        <i class="bi bi-journal-text me-2"></i> <?= CHtml::encode($this->pageTitle) ?>
    </h3>

    <?php if (Yii::app()->user->hasFlash('success')): ?>
        <div class="alert alert-success"><?= Yii::app()->user->getFlash('success') ?></div>
    <?php endif; ?>

    <?php if (Yii::app()->user->hasFlash('error')): ?>
        <div class="alert alert-danger"><?= Yii::app()->user->getFlash('error') ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <?php
        $this->widget('zii.widgets.grid.CGridView', [
            'dataProvider' => $dataProvider,
            'itemsCssClass' => 'table table-bordered table-striped table-hover align-middle',
            'columns' => [
                [
                    'name' => 'id',
                    'headerHtmlOptions' => ['style' => 'text-align:center; width:70px;'],
                    'htmlOptions' => ['style' => 'text-align:center;'],
                ],
                [
                    'name' => 'pasien',
                    'header' => 'Nama Pasien',
                    'value' => '$data->pasien ? CHtml::encode($data->pasien->nama) : "-"',
                    'headerHtmlOptions' => ['style' => 'text-align:center;'],
                    'htmlOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'name' => 'tanggal_kunjungan',
                    'header' => 'Tanggal Kunjungan',
                    'value' => 'Yii::app()->dateFormatter->format("dd MMM yyyy HH:mm", strtotime($data->tanggal_kunjungan))',
                    'headerHtmlOptions' => ['style' => 'text-align:center; width:160px;'],
                    'htmlOptions' => ['style' => 'text-align:center; white-space: nowrap;'],
                ],
                [
                    'name' => 'jenis_kunjungan',
                    'headerHtmlOptions' => ['style' => 'text-align:center; width:150px;'],
                    'htmlOptions' => ['style' => 'text-align:center;'],
                ],
                [
                    'header' => 'Tanggal Kunjungan',
                    'class' => 'CButtonColumn',
                    'template' => '{inputTindakan} {selesai}',
                    'buttons' => [
                        'inputTindakan' => [
                            'label' => '<i class="bi bi-plus-circle"></i> Input Tindakan',
                            'url' => 'Yii::app()->createUrl("dokter/inputTindakanObat", ["kunjungan_id"=>$data->id])',
                            'options' => ['class' => 'btn btn-success btn-sm me-2', 'title' => 'Input Tindakan'],
                            'imageUrl' => false,
                        ],
                        'selesai' => [
                            'label' => '<i class="bi bi-check2-circle"></i> Selesai',
                            'url' => 'Yii::app()->createUrl("dokter/selesai", ["id"=>$data->id])',
                            'options' => ['class' => 'btn btn-success btn-sm', 'title' => 'Selesai'],
                            'visible' => '$data->status === "pendaftaran"',
                            'imageUrl' => false,
                        ],
                    ],
                    'htmlOptions' => ['style' => 'width:220px; text-align:center;'],
                    'headerHtmlOptions' => ['style' => 'text-align:center;'],
                ],
            ],
        ]);
        ?>
    </div>
</div>

<!-- Bootstrap Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
