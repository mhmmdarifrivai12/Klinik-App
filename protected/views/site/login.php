<?php
$this->pageTitle = 'Login';
?>
<div class="container" style="max-width:480px; margin-top:40px;">
    <div class="panel panel-default">
        <div class="panel-heading"><h4>Login</h4></div>
        <div class="panel-body">
            <?php $form=$this->beginWidget('CActiveForm', ['id'=>'login-form','enableClientValidation'=>true,'htmlOptions'=>['class'=>'form-horizontal']]); ?>

            <div class="form-group">
                <?php echo $form->labelEx($model,'username', ['class'=>'col-sm-3 control-label']); ?>
                <div class="col-sm-9">
                    <?php echo $form->textField($model,'username', ['class'=>'form-control']); ?>
                    <?php echo $form->error($model,'username'); ?>
                </div>
            </div>

            <div class="form-group">
                <?php echo $form->labelEx($model,'password', ['class'=>'col-sm-3 control-label']); ?>
                <div class="col-sm-9">
                    <?php echo $form->passwordField($model,'password', ['class'=>'form-control']); ?>
                    <?php echo $form->error($model,'password'); ?>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                    <button class="btn btn-primary" type="submit">Login</button>
                    <?php echo CHtml::link('Register', ['site/register'], ['class'=>'btn btn-default']); ?>
                </div>
            </div>

            <?php $this->endWidget(); ?>
        </div>
    </div>
</div>
