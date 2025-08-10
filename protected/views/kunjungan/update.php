<?php
$this->pageTitle = "Update Kunjungan #{$model->id}";
?>

<div class="container mt-3">
    <h2>Edit Kunjungan</h2>

    <?php $form = $this->beginWidget('CActiveForm', [
        'id' => 'kunjungan-form',
        'enableAjaxValidation' => false,
        'htmlOptions' => ['class' => 'needs-validation', 'novalidate' => true],
    ]); ?>

    <div class="form-group mb-3">
        <?php echo $form->labelEx($model, 'pasien_id'); ?>
        <?php echo $form->dropDownList($model, 'pasien_id', $pasienList, ['class' => 'form-select']); ?>
        <?php echo $form->error($model, 'pasien_id'); ?>
    </div>

    <div class="form-group mb-3">
        <?php echo $form->labelEx($model, 'tanggal_kunjungan'); ?>
        <?php echo $form->textField($model, 'tanggal_kunjungan', ['class' => 'form-control', 'type' => 'datetime-local', 
            'value' => date('Y-m-d\TH:i', strtotime($model->tanggal_kunjungan))]); ?>
        <?php echo $form->error($model, 'tanggal_kunjungan'); ?>
    </div>

    <div class="form-group mb-3">
        <?php echo $form->labelEx($model, 'jenis_kunjungan'); ?>
        <?php echo $form->textField($model, 'jenis_kunjungan', ['class' => 'form-control']); ?>
        <?php echo $form->error($model, 'jenis_kunjungan'); ?>
    </div>

    <div class="form-group mb-3">
        <?php echo $form->labelEx($model, 'status'); ?>
        <?php echo $form->dropDownList($model, 'status', ['pendaftaran'=>'pendaftaran', 'selesai'=>'Selesai', 'batal'=>'Batal'], ['class' => 'form-select']); ?>
        <?php echo $form->error($model, 'status'); ?>
    </div>

    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <?= CHtml::link('Batal', ['index'], ['class'=>'btn btn-secondary ms-2']) ?>

    <?php $this->endWidget(); ?>
</div>

<script>
// Contoh validasi Bootstrap 5 (opsional)
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})()
</script>
