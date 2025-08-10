<?php
$form = $this->beginWidget('CActiveForm', [
    'id'=>'kunjungan-form',
    'enableAjaxValidation'=>false,
]);
?>

<div class="container mt-4">

    <!-- Card Form -->
    <div class="card shadow border-0">
        <div class="card-header bg-success text-white fw-bold">
            <i class="bi bi-journal-plus me-2"></i>
            <?php echo $model->isNewRecord ? 'Form Pendaftaran Kunjungan' : 'Edit Data Kunjungan'; ?>
        </div>

        <div class="card-body">

            <!-- Pasien -->
            <div class="mb-3">
                <?php echo $form->labelEx($model,'pasien_id', ['class'=>'form-label fw-semibold']); ?>
                <?php
                    echo $form->dropDownList($model, 'pasien_id',
                        CHtml::listData(Pasien::model()->findAll(['order'=>'nama ASC']), 'id', 'nama'),
                        ['class'=>'form-select', 'prompt'=>'-- Pilih Pasien --']
                    );
                ?>
                <?php echo $form->error($model,'pasien_id', ['class'=>'text-danger small']); ?>
            </div>

            <!-- Jenis Kunjungan -->
            <div class="mb-3">
                <?php echo $form->labelEx($model,'jenis_kunjungan', ['class'=>'form-label fw-semibold']); ?>
                <?php echo $form->textField($model,'jenis_kunjungan', [
                    'class'=>'form-control',
                    'placeholder'=>'Misal: Periksa Umum'
                ]); ?>
                <?php echo $form->error($model,'jenis_kunjungan', ['class'=>'text-danger small']); ?>
            </div>

            <!-- Status -->
            <div class="mb-3">
                <?php echo $form->labelEx($model,'status', ['class'=>'form-label fw-semibold']); ?>
                <?php echo $form->dropDownList($model,'status',[
                    'pendaftaran'=>'Pendaftaran',
                    'selesai'=>'Selesai'
                ], ['class'=>'form-select']); ?>
                <?php echo $form->error($model,'status', ['class'=>'text-danger small']); ?>
            </div>

        </div>

        <!-- Tombol Submit -->
        <div class="card-footer text-end">
            <?php echo CHtml::submitButton(
                $model->isNewRecord ? '<i class="bi bi-check-circle me-1"></i> Daftar' : '<i class="bi bi-save me-1"></i> Update',
                ['class'=>'btn btn-success fw-semibold', 'encode'=>false]
            ); ?>
        </div>
    </div>

</div>

<?php $this->endWidget(); ?>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
