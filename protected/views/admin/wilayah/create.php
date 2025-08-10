<?php
$this->pageTitle = 'Tambah Wilayah';
?>

<div class="container mt-3">
    <h2>Tambah Wilayah</h2>

    <?php echo $this->renderPartial('_form', ['model'=>$model]); ?>

    <p>
        <?php echo CHtml::link('Kembali ke Daftar', ['index'], ['class'=>'btn btn-success mt-3']); ?>
    </p>
</div>
