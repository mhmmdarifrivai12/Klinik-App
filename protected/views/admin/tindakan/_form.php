<?php
$form = $this->beginWidget('CActiveForm', [
    'id'=>'tindakan-form',
    'enableAjaxValidation'=>false,
]);
?>

<div class="form-group">
    <?php echo $form->labelEx($model,'kode'); ?>
    <?php echo $form->textField($model,'kode', ['class'=>'form-control']); ?>
    <?php echo $form->error($model,'kode'); ?>
</div>

<div class="form-group">
    <?php echo $form->labelEx($model,'nama'); ?>
    <?php echo $form->textField($model,'nama', ['class'=>'form-control']); ?>
    <?php echo $form->error($model,'nama'); ?>
</div>

<div class="form-group">
    <?php echo $form->labelEx($model,'biaya'); ?>
    <?php echo $form->textField($model,'biaya', ['class'=>'form-control']); ?>
    <?php echo $form->error($model,'biaya'); ?>
</div>

<div class="form-group mt-3">
    <?php echo CHtml::submitButton($model->isNewRecord ? 'Simpan' : 'Update', ['class'=>'btn btn-primary']); ?>
</div>

<?php $this->endWidget(); ?>
