<?php
/* @var $kunjungan Kunjungan */
/* @var $totalTagihan float */

$this->pageTitle = "Detail Tagihan Kunjungan #{$kunjungan->id}";
?>

<div class="container my-4">

    <div class="mb-4">
        <h3><?= CHtml::encode($this->pageTitle) ?></h3>
        <p><strong>Pasien:</strong> <?= CHtml::encode($kunjungan->pasien->nama) ?></p>
        <p><strong>Tanggal Kunjungan:</strong> <?= date('d-m-Y H:i', strtotime($kunjungan->tanggal_kunjungan)) ?></p>
    </div>

    <div class="mb-4">
        <h4>Rincian Tindakan</h4>
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Nama Tindakan</th>
                    <th>Biaya</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($kunjungan->kunjunganTindakan)): ?>
                    <?php foreach ($kunjungan->kunjunganTindakan as $item): ?>
                        <tr>
                            <td><?= CHtml::encode($item->tindakan->nama) ?></td>
                            <td>Rp <?= number_format($item->tindakan->biaya, 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="2" class="text-center">Tidak ada data tindakan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mb-4">
        <h4>Rincian Obat</h4>
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Nama Obat</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($kunjungan->kunjunganObat)): ?>
                    <?php foreach ($kunjungan->kunjunganObat as $item): ?>
                        <tr>
                            <td><?= CHtml::encode($item->obat->nama) ?></td>
                            <td>Rp <?= number_format($item->obat->harga, 0, ',', '.') ?></td>
                            <td><?= $item->jumlah ?></td>
                            <td>Rp <?= number_format($item->obat->harga * $item->jumlah, 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center">Tidak ada data obat.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="fs-5 fw-bold text-end">
        Total Tagihan: Rp <?= number_format($totalTagihan, 0, ',', '.') ?>
    </div>

</div>
