<?php
/* @var $this UserController */
/* @var $model User */


$this->pageTitle = 'Data Users';
?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-success fw-bold">
            <i class="bi bi-people-fill"></i> Data Users
        </h2>
        <br>
        <?php echo CHtml::link('<i class="bi bi-plus-circle"></i> Tambah User', ['create'], ['class' => 'btn btn-success']); ?>
    </div>
    <br>

    <?php if (Yii::app()->user->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= Yii::app()->user->getFlash('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php $this->widget('zii.widgets.grid.CGridView', [
        'id' => 'user-grid',
        'dataProvider' => $model->search(),
        'filter' => null,
        'itemsCssClass' => 'table table-striped table-bordered align-middle',
        'htmlOptions' => ['class' => 'table-responsive'],
        'columns' => [
            [
                'name' => 'id',
                'headerHtmlOptions' => ['style' => 'width:60px; text-align:center;'],
                'htmlOptions' => ['style' => 'text-align:center;'],
            ],
            [
                'name' => 'username',
                'headerHtmlOptions' => ['style' => 'text-align:center;'],
                'htmlOptions' => ['style' => 'text-align:left;'],
            ],
            [
                'name' => 'role',
                'headerHtmlOptions' => ['style' => 'text-align:center;'],
                'htmlOptions' => ['style' => 'text-transform: capitalize; text-align:center;'],
            ],
            [
                'name' => 'created_at',
                'value' => 'Yii::app()->dateFormatter->format("dd MMM yyyy HH:mm", strtotime($data->created_at))',
                'headerHtmlOptions' => ['style' => 'width:150px; text-align:center; white-space: nowrap;'],
                'htmlOptions' => ['style' => 'text-align:center; white-space: nowrap;'],
            ],
            [
                'header' => 'Aksi',
                'type' => 'raw',
                'headerHtmlOptions' => ['style' => 'width:120px; text-align:center;'],
                'htmlOptions' => ['style' => 'text-align:center;'],
                'value' => function ($data) {
                        $updateUrl = Yii::app()->createUrl('user/update', ['id' => $data->id]);
                        $deleteUrl = Yii::app()->createUrl('user/delete', ['id' => $data->id]);
                        return '
                        <a href="' . $updateUrl . '" class="btn btn-sm btn-warning me-1" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="' . $deleteUrl . '" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm(\'Anda yakin ingin menghapus data ini?\');">
                            <i class="bi bi-trash"></i>
                        </a>
                    ';
                    },
            ],
        ],
    ]); ?>

</div>

<style>
    h2.page-title {
        color: #2e8b57;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .table {
        border-collapse: collapse;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        background-color: white;
    }

    .table thead th {
        background-color: #e6f2ec;
        color: #2e8b57;
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
    }

    .table tbody td {
        vertical-align: middle;
    }

    .btn-primary {
        background-color: #2e8b57;
        border-color: #2e8b57;
    }

    .btn-primary:hover {
        background-color: #256b45;
        border-color: #256b45;
    }

    .btn-warning {
        background-color: #ffc107;
        border: none;
    }

    .btn-danger {
        background-color: #dc3545;
        border: none;
    }
</style>

<!-- Bootstrap Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />