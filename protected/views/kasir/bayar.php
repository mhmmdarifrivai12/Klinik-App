<?php
/* @var $this KasirController */
/* @var $model Pembayaran */
/* @var $kunjungan Kunjungan */

$this->pageTitle = "Pembayaran Kunjungan #{$kunjungan->id}";
?>

<div class="container my-4">

    <h3><?= CHtml::encode($this->pageTitle) ?></h3>

    <p><strong>Pasien:</strong> <?= CHtml::encode($kunjungan->pasien->nama) ?></p>
    <p><strong>Tanggal Kunjungan:</strong> <?= date('d-m-Y H:i', strtotime($kunjungan->tanggal_kunjungan)) ?></p>

    <?php if (Yii::app()->user->hasFlash('error')): ?>
        <div class="alert alert-danger"><?= Yii::app()->user->getFlash('error') ?></div>
    <?php endif; ?>

    <?php $form = $this->beginWidget('CActiveForm', [
        'id' => 'pembayaran-form',
        'enableAjaxValidation' => false,
        'htmlOptions' => ['class' => 'table-responsive'],
    ]); ?>

    <table class="table table-bordered w-50">
        <tbody>
            <tr>
                <th style="width: 35%; vertical-align: middle;">
                    <?= $form->labelEx($model, 'total_bayar') ?>
                </th>
                <td>
                    <?= $form->textField($model, 'total_bayar', [
                        'class' => 'form-control',
                        'type' => 'number',
                        'min' => 0,
                        'step' => '0.01',
                        'required' => true,
                    ]) ?>
                    <?= $form->error($model, 'total_bayar', ['class' => 'text-danger']) ?>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="text-end">
                    <?= CHtml::submitButton('Bayar', ['class' => 'btn btn-primary me-2']) ?>
                    <?= CHtml::link('Batal', ['kasir/view', 'id' => $kunjungan->id], ['class' => 'btn btn-secondary']) ?>
                </td>
            </tr>
        </tbody>
    </table>

    <?php $this->endWidget(); ?>

</div>
