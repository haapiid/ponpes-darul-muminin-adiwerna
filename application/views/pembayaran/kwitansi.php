<!DOCTYPE html>
<html>

<head>
    <style>
        @page {
            size: 32cm 10cm;
            margin: 0;
        }

        body {
            margin: 0;
            font-family: sans-serif;
            background-image: url('<?= base_url('assets/Kwitansi.png') ?>');
            background-size: 100% 100%;
            background-repeat: no-repeat;
            background-position: top left;
            position: relative;
            height: 100%;
        }

        .isi {
            padding: 120px 80px 40px 210px;
            font-size: 20px;
            position: relative;
            min-height: 420px;
        }

        .field {
            margin-bottom: 8px;
        }

        .field span {
            font-weight: bold;
        }

        .checklist {
            margin-left: 20px;
            margin-top: 10px;
        }

        .checklist div {
            margin: 2px 0;
        }

        .ttd {
            position: absolute;
            right: 50px;
            bottom: 20px;
            text-align: center;
            font-size: 20px;
        }
    </style>
</head>

<body>
    <div class="isi">
        <?php
        $status = $pembayaran['status'];
        $show_details = !in_array($status, ['Belum Lunas', 'Menunggu Validasi', 'Ditolak']);
        ?>
        <div class="field">Telah terima dari : <span><?= $pembayaran['nama_santri'] ?? '-' ?></span></div>
        <div class="field">Uang sejumlah : <span>Rp <?= $show_details ? number_format($pembayaran['jumlah'], 0, ',', '.') : '-' ?></span></div>
        <div class="field">Untuk Pembayaran : <b><?= $pembayaran['jenis_pembayaran'] ?></b></div>

        <div class="checklist">
            <div>
                <input type="checkbox" <?= ($show_details && $pembayaran['jenis_pembayaran'] == 'Pendaftaran') ? 'checked' : '' ?>> Pendaftaran
            </div>
            <div>
                <input type="checkbox" <?= ($show_details && $pembayaran['jenis_pembayaran'] == 'Daftar Ulang') ? 'checked' : '' ?>> Daftar Ulang
            </div>
            <div>
                <input type="checkbox" <?= ($show_details && $pembayaran['jenis_pembayaran'] == 'SPP') ? 'checked' : '' ?>> SPP
            </div>
        </div>

        <?php if ($show_details): ?>
            <div class="ttd">
                <div>Tegal, <?= date('d-m-Y', strtotime($pembayaran['tanggal_pembayaran'])) ?></div>
                <br><br><br>
                <div>Pengurus</div>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>