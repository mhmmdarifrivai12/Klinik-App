<?php
$form = $this->beginWidget('CActiveForm', [
    'id'=>'obat-form',
    'enableAjaxValidation'=>false,
]);
?>

<div class="form-group">
    <?php echo $form->labelEx($model,'kode'); ?>
    <?php echo $form->textField($model,'kode', ['class'=>'form-control', 'maxlength'=>10]); ?>
    <?php echo $form->error($model,'kode'); ?>
</div>

<div class="form-group">
    <?php echo $form->labelEx($model,'nama'); ?>
    <?php echo $form->textField($model,'nama', ['class'=>'form-control', 'maxlength'=>100]); ?>
    <?php echo $form->error($model,'nama'); ?>
</div>

<div class="form-group">
    <?php echo $form->labelEx($model,'harga'); ?>
    <?php echo $form->textField($model,'harga', ['class'=>'form-control']); ?>
    <?php echo $form->error($model,'harga'); ?>
</div>

<div class="form-group">
    <?php echo $form->labelEx($model,'stok'); ?>
    <?php echo $form->textField($model,'stok', ['class'=>'form-control']); ?>
    <?php echo $form->error($model,'stok'); ?>
</div>

<div class="form-group mt-3">
    <?php echo CHtml::submitButton($model->isNewRecord ? 'Simpan' : 'Update', ['class'=>'btn btn-primary']); ?>
</div>

<?php $this->endWidget(); ?>
