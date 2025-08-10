<?php
$this->pageTitle = 'Register';
?>

<div class="container" style="max-width:640px; margin-top:40px;">
    <div class="panel panel-default">
        <div class="panel-heading"><h4>Register Akun</h4></div>
        <div class="panel-body">

            <?php $form = $this->beginWidget('CActiveForm', [
                'id' => 'register-form',
                'enableClientValidation' => true,
                'htmlOptions' => ['class' => 'form-horizontal'],
                'clientOptions' => [
                    'validateOnSubmit' => true,
                ],
            ]); ?>

            <div class="form-group">
                <?php echo $form->labelEx($model, 'username', ['class' => 'col-sm-3 control-label']); ?>
                <div class="col-sm-9">
                    <?php echo $form->textField($model, 'username', ['class' => 'form-control']); ?>
                    <?php echo $form->error($model, 'username'); ?>
                </div>
            </div>

            <div class="form-group">
                <?php echo $form->labelEx($model, 'password', ['class' => 'col-sm-3 control-label']); ?>
                <div class="col-sm-9">
                    <?php echo $form->passwordField($model, 'password', ['class' => 'form-control']); ?>
                    <?php echo $form->error($model, 'password'); ?>
                </div>
            </div>

            <div class="form-group">
                <?php echo $form->labelEx($model, 'password_repeat', ['class' => 'col-sm-3 control-label']); ?>
                <div class="col-sm-9">
                    <?php echo $form->passwordField($model, 'password_repeat', ['class' => 'form-control']); ?>
                    <?php echo $form->error($model, 'password_repeat'); ?>
                </div>
            </div>

            <div class="form-group">
                <?php echo $form->labelEx($model, 'role', ['class' => 'col-sm-3 control-label']); ?>
                <div class="col-sm-9">
                    <?php
                    echo $form->dropDownList(
                        $model,
                        'role',
                        ['admin' => 'Admin', 'pendaftaran' => 'Pendaftaran', 'dokter' => 'Dokter', 'kasir' => 'Kasir'],
                        ['class' => 'form-control', 'prompt' => 'Pilih Role']
                    );
                    ?>
                    <?php echo $form->error($model, 'role'); ?>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                    <button type="submit" class="btn btn-success">Register</button>
                    <?php echo CHtml::link('Ke Login', ['site/login'], ['class' => 'btn btn-default']); ?>
                </div>
            </div>

            <?php $this->endWidget(); ?>

        </div>
    </div>
</div>
