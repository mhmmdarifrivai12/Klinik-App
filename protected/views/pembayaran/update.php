<?php
$this->pageTitle = $model->isNewRecord ? 'Tambah Kunjungan' : 'Edit Kunjungan';
?>

<div class="container mt-3">
    <h2><?php echo $this->pageTitle; ?></h2>

    <?php echo $this->renderPartial('_form', ['model'=>$model]); ?>

    <p>
        <?php echo CHtml::link('Kembali ke Daftar', ['index'], ['class'=>'btn btn-secondary mt-3']); ?>
    </p>
</div>
