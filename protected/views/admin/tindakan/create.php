<?php
$this->pageTitle = 'Tambah Tindakan';
?>

<div class="container mt-3">
    <h2>Tambah Tindakan</h2>

    <?php echo $this->renderPartial('_form', ['model'=>$model]); ?>

    <p>
        <?php echo CHtml::link('Kembali ke Daftar', ['index'], ['class'=>'btn btn-secondary mt-3']); ?>
    </p>
</div>
