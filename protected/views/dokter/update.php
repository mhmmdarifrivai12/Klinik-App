<?php
$this->pageTitle = 'Input Tindakan dan Obat';
?>

<h2>Input Tindakan dan Obat</h2>

<p><strong>Pasien:</strong> <?php echo CHtml::encode($modelKunjungan->pasien->nama); ?></p>
<p><strong>Tanggal Kunjungan:</strong> <?php echo date('d M Y H:i', strtotime($modelKunjungan->tanggal_kunjungan)); ?></p>

<?php if(Yii::app()->user->hasFlash('success')): ?>
    <div class="alert alert-success"><?php echo Yii::app()->user->getFlash('success'); ?></div>
<?php endif; ?>
<?php if(Yii::app()->user->hasFlash('error')): ?>
    <div class="alert alert-danger"><?php echo Yii::app()->user->getFlash('error'); ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-6">
        <h4>Tindakan Medis</h4>
        <?php $form=$this->beginWidget('CActiveForm', ['id'=>'tindakan-form']); ?>
            <div class="form-group">
                <?php echo $form->labelEx($modelTindakan, 'tindakan_id'); ?>
                <?php echo $form->dropDownList($modelTindakan, 'tindakan_id', $listTindakan, ['class'=>'form-control', 'prompt'=>'Pilih Tindakan']); ?>
                <?php echo $form->error($modelTindakan, 'tindakan_id'); ?>
            </div>
            <div class="form-group">
                <?php echo CHtml::submitButton('Simpan Tindakan', ['class'=>'btn btn-primary']); ?>
            </div>
        <?php $this->endWidget(); ?>
    </div>

    <div class="col-md-6">
        <h4>Obat yang Diresepkan</h4>
        <?php $form=$this->beginWidget('CActiveForm', ['id'=>'obat-form']); ?>
            <div class="form-group">
                <?php echo $form->labelEx($modelObat, 'obat_id'); ?>
                <?php echo $form->dropDownList($modelObat, 'obat_id', $listObat, ['class'=>'form-control', 'prompt'=>'Pilih Obat']); ?>
                <?php echo $form->error($modelObat, 'obat_id'); ?>
            </div>
            <div class="form-group">
                <?php echo $form->labelEx($modelObat, 'jumlah'); ?>
                <?php echo $form->numberField($modelObat, 'jumlah', ['class'=>'form-control', 'min'=>1]); ?>
                <?php echo $form->error($modelObat, 'jumlah'); ?>
            </div>
            <div class="form-group">
                <?php echo CHtml::submitButton('Simpan Obat', ['class'=>'btn btn-success']); ?>
            </div>
        <?php $this->endWidget(); ?>
    </div>
</div>
