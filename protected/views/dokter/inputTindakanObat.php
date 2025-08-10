<?php
/* @var $this DokterController */
/* @var $kunjungan Kunjungan */
/* @var $modelTindakan KunjunganTindakan */
/* @var $modelObat KunjunganObat */
/* @var $listTindakan array */
/* @var $listObat array */

$this->pageTitle = "Input Tindakan & Obat untuk Pasien: {$kunjungan->pasien->nama}";
?>

<div class="d-flex align-items-center mb-4">
    <i class="bi bi-journal-medical text-primary fs-2 me-3"></i>
    <h1 class="h3 fw-bold mb-0"><?= CHtml::encode($this->pageTitle) ?></h1>
</div>

<?php if(Yii::app()->user->hasFlash('success')): ?>
    <div class="alert alert-success"><?php echo Yii::app()->user->getFlash('success'); ?></div>
<?php endif; ?>

<?php if(Yii::app()->user->hasFlash('error')): ?>
    <div class="alert alert-danger"><?php echo Yii::app()->user->getFlash('error'); ?></div>
<?php endif; ?>

<div class="form">

<?php $form = $this->beginWidget('CActiveForm', [
    'id'=>'tindakan-obat-form',
    'enableAjaxValidation'=>false,
    'htmlOptions' => ['class' => 'form-horizontal'],
]); ?>

    <div class="form-group">
        <?php echo $form->labelEx($modelTindakan, 'tindakan_id', ['class'=>'col-sm-2 control-label']); ?>
        <div class="col-sm-6">
            <?php echo $form->dropDownList($modelTindakan, 'tindakan_id', $listTindakan, ['class'=>'form-control', 'prompt'=>'Pilih Tindakan']); ?>
            <?php echo $form->error($modelTindakan, 'tindakan_id', ['class'=>'text-danger']); ?>
        </div>
    </div>

    <hr>

    <div class="form-group">
        <?php echo $form->labelEx($modelObat, 'obat_id', ['class'=>'col-sm-2 control-label']); ?>
        <div class="col-sm-6">
            <?php echo $form->dropDownList($modelObat, 'obat_id', $listObat, ['class'=>'form-control', 'prompt'=>'Pilih Obat']); ?>
            <?php echo $form->error($modelObat, 'obat_id', ['class'=>'text-danger']); ?>
        </div>
    </div>

    <div class="form-group">
        <?php echo $form->labelEx($modelObat, 'jumlah', ['class'=>'col-sm-2 control-label']); ?>
        <div class="col-sm-2">
            <?php echo $form->numberField($modelObat, 'jumlah', ['class'=>'form-control', 'min'=>1]); ?>
            <?php echo $form->error($modelObat, 'jumlah', ['class'=>'text-danger']); ?>
        </div>
    </div>

    <div class="form-group">
        <div class="col-sm-offset-2 col-sm-6">
            <?php echo CHtml::submitButton('Simpan', ['class'=>'btn btn-primary']); ?>
        </div>
    </div>

<?php $this->endWidget(); ?>

</div><!-- form -->
