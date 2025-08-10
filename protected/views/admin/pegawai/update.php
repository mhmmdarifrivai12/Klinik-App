<?php
$this->pageTitle = 'Edit Pegawai';
?>

<div class="container mt-3">
    <h2>Edit Pegawai</h2>

    <?php echo $this->renderPartial('_form', ['model' => $model, 'listUsers' => $listUsers]); ?>

    <p>
        <?php echo CHtml::link('Kembali ke Daftar', ['index'], ['class' => 'btn btn-secondary mt-3']); ?>
    </p>
</div>
