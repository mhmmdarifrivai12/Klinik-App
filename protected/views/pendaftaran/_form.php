<?php
/* @var $this PendaftaranController */
/* @var $model Pasien */
/* @var $form CActiveForm */
?>

<div class="card p-4 shadow-sm">

<?php $form = $this->beginWidget('CActiveForm', [
    'id' => 'pendaftaran-form',
    'enableAjaxValidation' => false,
]); ?>

<div class="row">
    <div class="col-md-6">
        <?= $form->labelEx($model, 'kode') ?>
        <?= $form->textField($model, 'kode', ['class' => 'form-control', 'readonly' => true]) ?>
        <?= $form->error($model, 'kode') ?>
    </div>
    <div class="col-md-6">
        <?= $form->labelEx($model, 'nama') ?>
        <?= $form->textField($model, 'nama', ['class' => 'form-control']) ?>
        <?= $form->error($model, 'nama') ?>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <?= $form->labelEx($model, 'tanggal_lahir') ?>
        <?= $form->dateField($model, 'tanggal_lahir', ['class' => 'form-control']) ?>
        <?= $form->error($model, 'tanggal_lahir') ?>
    </div>
    <div class="col-md-6">
        <?= $form->labelEx($model, 'jenis_kelamin') ?>
        <?= $form->dropDownList(
            $model,
            'jenis_kelamin',
            ['L' => 'Laki-laki', 'P' => 'Perempuan'],
            ['class' => 'form-control', 'prompt' => 'Pilih Jenis Kelamin']
        ) ?>
        <?= $form->error($model, 'jenis_kelamin') ?>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <?= $form->labelEx($model, 'wilayah_id') ?>
        <?= $form->dropDownList(
            $model,
            'wilayah_id',
            CHtml::listData(Wilayah::model()->findAll(), 'id', 'nama'),
            ['class' => 'form-control', 'prompt' => 'Pilih Wilayah']
        ) ?>
        <?= $form->error($model, 'wilayah_id') ?>
    </div>
    <div class="col-md-6">
        <?= $form->labelEx($model, 'no_hp') ?>
        <?= $form->textField($model, 'no_hp', ['class' => 'form-control']) ?>
        <?= $form->error($model, 'no_hp') ?>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-12">
        <?= $form->labelEx($model, 'alamat') ?>
        <?= $form->textArea($model, 'alamat', ['class' => 'form-control', 'rows' => 3]) ?>
        <?= $form->error($model, 'alamat') ?>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <?= CHtml::label('Jenis Kunjungan', 'jenis_kunjungan') ?>
        <?= CHtml::dropDownList(
            'Pasien[jenis_kunjungan]',
            $model->jenis_kunjungan,
            [
                'Rawat Jalan' => 'Rawat Jalan',
                'Rawat Inap' => 'Rawat Inap',
                'Kontrol' => 'Kontrol',
            ],
            ['class' => 'form-control', 'prompt' => 'Pilih Jenis Kunjungan']
        ) ?>
    </div>
</div>
<br>

<div class="form-group mt-4">
    <?= CHtml::submitButton($model->isNewRecord ? 'Daftar' : 'Update', ['class' => 'btn btn-primary']) ?>
</div>

<?php $this->endWidget(); ?>

</div>
