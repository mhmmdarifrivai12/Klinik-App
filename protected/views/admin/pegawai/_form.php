<?php
$form = $this->beginWidget('CActiveForm', [
    'id' => 'pegawai-form',
    'enableAjaxValidation' => false,
]);
?>

<div class="form-group">
    <?php echo $form->labelEx($model, 'user_id'); ?>
    <?php echo $form->dropDownList($model, 'user_id', $listUsers, ['class' => 'form-control', 'prompt' => '-- Pilih User --']); ?>
    <?php echo $form->error($model, 'user_id'); ?>
</div>

<div class="form-group">
    <?php echo $form->labelEx($model, 'nama'); ?>
    <?php echo $form->textField($model, 'nama', ['class' => 'form-control']); ?>
    <?php echo $form->error($model, 'nama'); ?>
</div>

<div class="form-group">
    <?php echo $form->labelEx($model, 'jabatan'); ?>
    <?php echo $form->textField($model, 'jabatan', ['class' => 'form-control']); ?>
    <?php echo $form->error($model, 'jabatan'); ?>
</div>

<div class="form-group">
    <?php echo $form->labelEx($model, 'no_hp'); ?>
    <?php echo $form->textField($model, 'no_hp', ['class' => 'form-control']); ?>
    <?php echo $form->error($model, 'no_hp'); ?>
</div>

<div class="form-group">
    <?php echo $form->labelEx($model, 'alamat'); ?>
    <?php echo $form->textArea($model, 'alamat', ['class' => 'form-control', 'rows' => 4]); ?>
    <?php echo $form->error($model, 'alamat'); ?>
</div>

<div class="form-group mt-3">
    <?php echo CHtml::submitButton($model->isNewRecord ? 'Simpan' : 'Update', ['class' => 'btn btn-primary']); ?>
</div>

<?php $this->endWidget(); ?>
