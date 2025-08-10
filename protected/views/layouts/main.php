<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <title><?php echo CHtml::encode($this->pageTitle); ?></title>

  <!-- Bootstrap 3 CSS -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="<?php echo Yii::app()->baseUrl; ?>/css/custom.css">


</head>

<body>

  <nav class="navbar navbar-custom">
    <div class="container">

      <div class="navbar-header">
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbarMain"
          aria-expanded="false" aria-controls="navbarMain">
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
        <?php echo CHtml::link('Klinik Inova Medika', ['site/index'], ['class' => 'navbar-brand']); ?>
      </div>

      <div id="navbarMain" class="navbar-collapse collapse">

        <ul class="nav navbar-nav">
          <?php if (!Yii::app()->user->isGuest):
            $role = Yii::app()->user->getState('role');

            if ($role === 'admin'): ?>
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true"
                  aria-expanded="false">
                  <i class="fas fa-database menu-icon-master"></i> Master Data <span class="caret"></span>
                </a>
                <ul class="dropdown-menu">
                  <li><?php echo CHtml::link('<i class="fas fa-map-marker-alt"></i> Wilayah', ['wilayah/index']); ?></li>
                  <li><?php echo CHtml::link('<i class="fas fa-users"></i> User', ['user/index']); ?></li>
                  <li><?php echo CHtml::link('<i class="fas fa-user-tie"></i> Pegawai', ['pegawai/index']); ?></li>
                  <li><?php echo CHtml::link('<i class="fas fa-stethoscope"></i> Tindakan', ['tindakan/index']); ?></li>
                  <li><?php echo CHtml::link('<i class="fas fa-pills"></i> Obat', ['obat/index']); ?></li>
                </ul>
              </li>
            <?php endif; ?>

            <?php if ($role === 'pendaftaran' || $role === 'admin'): ?>
              <li>
                <?php echo CHtml::link('<i class="fas fa-tachometer-alt menu-icon-dashboard"></i> Dashboard Pendaftaran', ['pendaftaran/dashboard']); ?>
              <li><?php echo CHtml::link('<i class="fas fa-notes-medical"></i> Kelola Kunjungan', ['kunjungan/index']); ?>

              </li>
            <?php endif; ?>

            <?php if ($role === 'dokter'): ?>
              <li><?php echo CHtml::link('Transaksi Tindakan & Obat', ['dokter/index']); ?></li>
              <li><?php echo CHtml::link('Riwayat Tindakan', ['dokter/riwayatTindakan']); ?></li>
            <?php endif; ?>

            <?php if ($role === 'kasir' || $role === 'admin'): ?>
              <li><?php echo CHtml::link('Pembayaran', ['pembayaran/index']); ?></li>
              </li>

            <?php endif; ?>

            <?php if ($role === 'admin'): ?>
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true"
                  aria-expanded="false">
                  <i class="fas fa-cogs menu-icon-lainnya"></i> Menu Lainnya <span class="caret"></span>
                </a>
                <ul class="dropdown-menu">
                  <li>
                    <?php echo CHtml::link('<i class="fas fa-notes-medical"></i> Kelola Kunjungan', ['kunjungan/index']); ?>
                  </li>
                  <li>
                    <?php echo CHtml::link('<i class="fas fa-cash-register"></i> Kelola Pembayaran', ['pembayaran/index']); ?>
                  </li>
                  <li>
                    <?php echo CHtml::link('<i class="fas fa-file-medical-alt"></i> Laporan Klinik', ['laporan/index']); ?>
                  </li>
                </ul>
              </li>
            <?php endif; ?>

          <?php endif; ?>
        </ul>

        <ul class="nav navbar-nav navbar-right">
          <?php if (Yii::app()->user->isGuest): ?>
            <li><?php echo CHtml::link('Login', ['site/login']); ?></li>
          <?php else: ?>
            <li class="navbar-text" style="color:#cce5ff;">
              Hai, <?php echo CHtml::encode(Yii::app()->user->getState('username')); ?>
              (<?php echo CHtml::encode(Yii::app()->user->getState('role')); ?>)
            </li>
            <li><?php echo CHtml::link('Logout', ['site/logout']); ?></li>
          <?php endif; ?>
        </ul>

      </div>
    </div>
  </nav>

  <div class="container" style="margin-top:20px;">
    <?php if (Yii::app()->user->hasFlash('success')): ?>
      <div class="alert alert-success">
        <?php echo Yii::app()->user->getFlash('success'); ?>
      </div>
    <?php endif; ?>

    <?php echo $content; ?>
  </div>

  <!-- jQuery & Bootstrap JS -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

</body>

</html>