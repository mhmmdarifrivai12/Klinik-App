<?php
$form = $this->beginWidget('CActiveForm', [
    'id'=>'pembayaran-form',
    'enableAjaxValidation'=>false,
]);
?>

<div class="form-group">
    <?php echo $form->labelEx($model,'kunjungan_id'); ?>
    <?php
        // Dropdown kunjungan yang belum dibayar (belum ada pembayaran)
        $kunjunganOptions = CHtml::listData(
            Kunjungan::model()->with('pembayaran')->findAll([
                'condition' => 'pembayaran.id IS NULL',
            ]),
            'id',
            function($data) {
                return "Kunjungan #".$data->id." - ".$data->pasien->nama;
            }
        );
        echo $form->dropDownList($model, 'kunjungan_id', $kunjunganOptions, ['class'=>'form-control', 'prompt'=>'-- Pilih Kunjungan --']);
    ?>
    <?php echo $form->error($model,'kunjungan_id'); ?>
</div>

<div class="form-group">
    <?php echo $form->labelEx($model,'total_tindakan'); ?>
    <?php echo $form->textField($model,'total_tindakan', ['class'=>'form-control', 'placeholder'=>'Total biaya tindakan']); ?>
    <?php echo $form->error($model,'total_tindakan'); ?>
</div>

<div class="form-group">
    <?php echo $form->labelEx($model,'total_obat'); ?>
    <?php echo $form->textField($model,'total_obat', ['class'=>'form-control', 'placeholder'=>'Total biaya obat']); ?>
    <?php echo $form->error($model,'total_obat'); ?>
</div>

<div class="form-group">
    <?php echo $form->labelEx($model,'total_bayar'); ?>
    <?php echo $form->textField($model,'total_bayar', ['class'=>'form-control', 'placeholder'=>'Total bayar']); ?>
    <?php echo $form->error($model,'total_bayar'); ?>
</div>

<div class="form-group mt-3">
    <?php echo CHtml::submitButton($model->isNewRecord ? 'Simpan Pembayaran' : 'Update Pembayaran', ['class'=>'btn btn-primary']); ?>
</div>

<?php $this->endWidget(); ?>
