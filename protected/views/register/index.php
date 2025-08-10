<div class="container mt-5">
    <h2>Register Admin</h2>
    <?php if (Yii::app()->user->hasFlash('success')): ?>
        <div class="alert alert-success">
            <?php echo Yii::app()->user->getFlash('success'); ?>
        </div>
    <?php endif; ?>

    <?php $form = $this->beginWidget('CActiveForm', [
        'id' => 'register-form',
        'htmlOptions' => ['class' => 'form-horizontal'],
    ]); ?>

    <div class="form-group">
        <?php echo $form->labelEx($model, 'username'); ?>
        <?php echo $form->textField($model, 'username', ['class' => 'form-control']); ?>
        <?php echo $form->error($model, 'username', ['class' => 'text-danger']); ?>
    </div>

    <div class="form-group">
        <?php echo $form->labelEx($model, 'password'); ?>
        <?php echo $form->passwordField($model, 'password', ['class' => 'form-control']); ?>
        <?php echo $form->error($model, 'password', ['class' => 'text-danger']); ?>
    </div>

    <button type="submit" class="btn btn-primary">Register</button>

    <?php $this->endWidget(); ?>
</div>
