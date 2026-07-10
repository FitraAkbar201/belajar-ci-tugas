<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
if (session()->getFlashData('success')) {
    ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php
}
?>

<div class="row">
    <?php foreach ($products as $key => $item): ?>
        <?php
        $hargaAsli   = $item['harga'];
        $hargaDiskon = $hargaAsli;

        if ($discount) {
            $hargaDiskon = max(0, $hargaAsli - $discount['nominal']);
        }
        ?>
        <div class="col-lg-6">
            <?= form_open('keranjang') ?>
            <?php
            echo form_hidden('id', (string) $item['id']);
            echo form_hidden('nama', $item['nama']);
            echo form_hidden('harga', (string) $hargaDiskon);
            echo form_hidden('foto', $item['foto']);
            ?>
            <div class="card">
                <div class="card-body">
                    <img src="<?= base_url() . "img/" . $item['foto'] ?>" alt="..." width="50%">
                    <h5 class="card-title">
                        <?= $item['nama'] ?><br>
                        <?php if ($discount): ?>
                            <del><?= number_to_currency($hargaAsli, 'IDR') ?></del>
                            <?= number_to_currency($hargaDiskon, 'IDR') ?>
                        <?php else: ?>
                            <?= number_to_currency($hargaAsli, 'IDR') ?>
                        <?php endif; ?>
                        <button type="submit" class="btn btn-info rounded-pill">Beli</button>
                    </h5>
                </div>
            </div>
            <?= form_close() ?>
        </div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>