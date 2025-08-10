<?php
/* @var $this PendaftaranController */
/* @var $model Pasien */
?>

<div class="container mt-4">
    <h2>Update Data Pasien</h2>
    <br>
    <?php if ($model->hasErrors()): ?>
        <div class="alert alert-danger">
            <?= CHtml::errorSummary($model, '', '', ['class'=>'mb-0']) ?>
        </div>
    <?php endif; ?>
    <?php $this->renderPartial('_form', ['model'=>$model]) ?>
</div>
    <p>
        <?= CHtml::link('<i class="bi bi-arrow-left"></i> Kembali ke Dashboard', ['pendaftaran/dashboard'], ['class'=>'btn btn-secondary']) ?>
    </p>
