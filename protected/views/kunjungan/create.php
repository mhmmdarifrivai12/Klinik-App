<?php
$this->pageTitle = "Pendaftaran Kunjungan Pasien";
?>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

<div class="container mt-4">

    <h2 class="mb-4 text-success fw-bold">
        <i class="bi bi-person-plus"></i> Pendaftaran Kunjungan Pasien
    </h2>

    <!-- CARD: Cari Pasien Lama -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <?php $this->widget('zii.widgets.grid.CGridView', [
                'id' => 'pasien-grid',
                'dataProvider' => $pasienModel->search(),
                'filter' => $pasienModel,
                'selectionChanged' => 'function(id) {
                    var selectedId = $.fn.yiiGridView.getSelection(id);
                    window.location.href = "' . $this->createUrl('create') . '&pasien_id=" + selectedId;
                }',
                'itemsCssClass' => 'table table-striped table-bordered align-middle',
                'columns' => [
                    [
                        'name' => 'kode',
                        'header' => 'Kode Pasien',
                        'htmlOptions' => ['style' => 'text-align:center;'],
                    ],
                    [
                        'name' => 'nama',
                        'header' => 'Nama Pasien',
                        'htmlOptions' => ['style' => 'text-align:left;'],
                    ],
                    [
                        'name' => 'tanggal_lahir',
                        'header' => 'Tanggal Lahir',
                        'htmlOptions' => ['style' => 'text-align:center;'],
                    ],
                    [
                        'name' => 'jenis_kelamin',
                        'header' => 'Jenis Kelamin',
                        'htmlOptions' => ['style' => 'text-align:center;'],
                    ],
                    [
                        'name' => 'no_hp',
                        'header' => 'No. HP',
                        'htmlOptions' => ['style' => 'text-align:center;'],
                    ],
                ],
                'htmlOptions' => ['style' => 'cursor:pointer;'],
            ]); ?>
        </div>
    </div>

    <!-- CARD: Form Pendaftaran Kunjungan -->
    <div class="card shadow-sm border-0">
        <h2 class="mb-4 text-success fw-bold">
            <i class="bi bi-person-plus"></i> Formulir Pendaftaran Kunjungan Baru
        </h2>
        <div class="card-body">
            <?php
            $form = $this->beginWidget('CActiveForm', [
                'id' => 'kunjungan-form',
                'enableAjaxValidation' => false,
                'htmlOptions' => ['class' => 'needs-validation', 'novalidate' => true],
            ]);

            $selectedPasienId = Yii::app()->request->getParam('pasien_id');

            if ($selectedPasienId) {
                $pasien = Pasien::model()->findByPk($selectedPasienId);
                echo "<div class='alert alert-info'><i class='bi bi-person-check'></i> Pasien lama terpilih: <strong>" . CHtml::encode($pasien->nama) . "</strong></div>";
                echo CHtml::hiddenField('Kunjungan[pasien_id]', $selectedPasienId);
            } else {
                echo '<div class="mb-3">';
                echo $form->labelEx($model, 'pasien_id');
                echo $form->dropDownList($model, 'pasien_id', CHtml::listData(Pasien::model()->findAll(), 'id', 'nama'), ['class' => 'form-select', 'prompt' => '-- Pilih Pasien --']);
                echo $form->error($model, 'pasien_id');
                echo '</div>';
            }
            ?>

            <div class="mb-3">
                <?php
                echo $form->labelEx($model, 'tanggal_kunjungan');
                echo $form->textField($model, 'tanggal_kunjungan', [
                    'class' => 'form-control',
                    'type' => 'datetime-local',
                    'value' => date('Y-m-d\TH:i'),
                ]);
                echo $form->error($model, 'tanggal_kunjungan');
                ?>
            </div>

            <div class="mb-3">
                <?php
                echo $form->labelEx($model, 'jenis_kunjungan');
                echo $form->textField($model, 'jenis_kunjungan', ['class' => 'form-control', 'placeholder' => 'Misal: Periksa Umum']);
                echo $form->error($model, 'jenis_kunjungan');
                ?>
            </div>
            <br>

            <div class="mt-3">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Daftarkan Kunjungan
                </button>
                <?= CHtml::link('<i class="bi bi-x-circle"></i> Batal', ['index'], ['class' => 'btn btn-secondary ms-2']) ?>
            </div>

            <?php $this->endWidget(); ?>
        </div>
    </div>

</div>
