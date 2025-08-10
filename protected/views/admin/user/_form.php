<?php
$form = $this->beginWidget('CActiveForm', [
    'id' => 'user-form',
    'enableAjaxValidation' => false,
]);
?>

<div class="form-group">
    <?php echo $form->labelEx($model, 'username'); ?>
    <?php echo $form->textField($model, 'username', ['class' => 'form-control']); ?>
    <?php echo $form->error($model, 'username'); ?>
</div>

<div class="form-group">
    <?php echo $form->labelEx($model, 'password'); ?>
    <?php echo $form->passwordField($model, 'password', ['class' => 'form-control', 'autocomplete' => 'new-password']); ?>
    <?php echo $form->error($model, 'password'); ?>
    <small class="form-text text-muted">Isi jika ingin mengubah password.</small>
</div>

<div class="form-group">
    <?php echo $form->labelEx($model, 'password_repeat'); ?>
    <?php echo $form->passwordField($model, 'password_repeat', ['class' => 'form-control', 'autocomplete' => 'new-password']); ?>
    <?php echo $form->error($model, 'password_repeat'); ?>
</div>

<div class="form-group">
    <?php echo $form->labelEx($model, 'role'); ?>
    <?php echo $form->dropDownList($model, 'role', ['admin' => 'Admin', 'pendaftaran' => 'pendaftaran', 'dokter' => 'Dokter', 'kasir' => 'Kasir'], ['class' => 'form-control']); ?>
    <?php echo $form->error($model, 'role'); ?>
</div>

<div class="form-group mt-3">
    <?php echo CHtml::submitButton($model->isNewRecord ? 'Simpan' : 'Update', ['class' => 'btn btn-primary']); ?>
</div>

<?php $this->endWidget(); ?>