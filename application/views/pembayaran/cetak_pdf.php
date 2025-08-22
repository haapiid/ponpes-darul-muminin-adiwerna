<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title><?= $title ?></title>
	<style>
		@page {
			size: A4 landscape;
			margin: 15mm;
		}

		body {
			font-family: "Times New Roman", Times, serif;
			line-height: 1.4;
			color: #000;
			font-size: 11pt;
		}

		.header {
			text-align: center;
			margin-bottom: 15px;
			position: relative;
		}

		.header img.logo {
			position: absolute;
			left: 0;
			top: 0;
			width: 120px;
			height: auto;
		}

		.header .kop {
			border-bottom: 3px double #000;
			padding-bottom: 10px;
			margin-bottom: 10px;
		}

		.header h2 {
			font-size: 14pt;
			margin: 5px 0;
			font-weight: bold;
		}

		.nama_ponpes {
			font-size: 16pt;
			margin: 5px 0;
			font-weight: bold;
		}

		.header h3 {
			font-size: 10pt;
			margin: 5px 0;
		}

		.judul-laporan {
			font-size: 14pt;
			text-decoration: underline;
			font-weight: bold;
			text-align: center;
			margin: 8px 0;
		}

		.periode-laporan {
			font-size: 12pt;
			font-weight: bold;
			text-align: center;
			margin-bottom: 10px;
		}

		.info-filter {
			margin: 8px 0;
			width: 100%;
		}

		.info-filter table {
			width: 100%;
			border-collapse: collapse;
		}

		.info-filter td {
			padding: 3px 8px;
			vertical-align: top;
			font-size: 10pt;
		}

		table.data {
			width: 100%;
			border-collapse: collapse;
			margin: 10px 0;
			page-break-inside: avoid;
			font-size: 10pt;
		}

		table.data th,
		table.data td {
			border: 1px solid #000;
			padding: 5px;
		}

		table.data th {
			background-color: #f2f2f2;
			font-weight: bold;
			text-align: center;
		}

		.text-center {
			text-align: center;
		}

		.text-right {
			text-align: right;
		}

		.total-row {
			font-weight: bold;
			background-color: #f5f5f5;
		}

		.footer {
			margin-top: 15px;
			width: 100%;
			clear: both;
		}

		.signature-table {
			width: 100%;
			border-collapse: collapse;
			margin-top: 40px;
		}

		.signature-table td {
			width: 33%;
			text-align: center;
			vertical-align: top;
		}

		.signature-line {
			border-top: 1px solid #000;
			width: 70%;
			margin-top: 30px;
			margin: 0 auto;
		}

		.footer-info {
			font-size: 9pt;
			margin-top: 20px;
			text-align: center;
			font-style: italic;
		}

		.status {
			padding: 2px 6px;
			border-radius: 3px;
			font-weight: bold;
			display: inline-block;
			font-size: 9pt;
		}

		.status-lunas {
			background-color: #d1fae5;
			color: #065f46;
			border: 1px solid #065f46;
		}

		.status-menunggu {
			background-color: #fef3c7;
			color: #92400e;
			border: 1px solid #92400e;
		}

		.status-ditolak {
			background-color: #fee2e2;
			color: #991b1b;
			border: 1px solid #991b1b;
		}

		.status-belum {
			background-color: #e5e7eb;
			color: #374151;
			border: 1px solid #374151;
		}
	</style>
</head>

<body>
	<div class="header">
		<img src="<?= base_url('assets/logo.png') ?>" alt="Logo Ponpes" class="logo">
		<div class="kop">
			<h2>YAYASAN DARUL MU'MIN</h2>
			<p class="nama_ponpes">PONDOK PESANTREN DARUL MU'MIN</p>
			<h3>Sekretariat : PPDM Gg. Pemuda Pancasila Ds. Ujungrusi Rt.30/3 Kec. Adiwerna Kab. Tegal Jateng</h3>
			<h3>Email: darulmumin4@gmail.com | No.WA: 0851-8461-6366</h3>
		</div>
		<div class="judul-laporan">LAPORAN PEMBAYARAN <?= strtoupper($jenis_pembayaran) ?></div>
	</div>

	<div class="info-filter">
		<table>
			<tr>
				<td width="15%">Status</td>
				<td width="35%">: <?= $status ? $status : 'Semua Status' ?></td>
			</tr>
			<tr>
				<td>Total Data</td>
				<td>: <?= count($payments) ?> transaksi</td>
				<td>Total Pembayaran</td>
				<td>: Rp <?= number_format(array_sum(array_column($payments, 'jumlah')), 0, ',', '.') ?></td>
			</tr>
			<tr>
				<td>Tanggal Cetak</td>
				<td colspan="3">: <?= $tanggal_cetak ?></td>
			</tr>
			<?php if ($bulan && $jenis_pembayaran == 'SPP'): ?>
				<tr>
					<td>Bulan</td>
					<td colspan="3">: <?= date('F', mktime(0, 0, 0, $bulan, 1)) ?></td>
				</tr>
			<?php endif; ?>
		</table>
	</div>

	<table class="data">
		<thead>
			<tr>
				<th width="4%">No</th>
				<th width="18%">Nama Santri</th>
				<th width="10%">NIS/NIK</th>
				<?php if ($jenis_pembayaran == 'SPP'): ?>
					<th width="10%">Bulan</th>
				<?php endif; ?>
				<th width="12%">Tanggal Bayar</th>
				<th width="10%">Metode</th>
				<th width="12%">Jumlah</th>
				<th width="8%">Status</th>
				<?php if ($jenis_pembayaran == 'SPP'): ?>
					<th width="10%">Tahun Ajaran</th>
					<th width="8%">Semester</th>
				<?php endif; ?>
			</tr>
		</thead>
		<tbody>
			<?php if (empty($payments)): ?>
				<tr>
					<td colspan="<?= ($jenis_pembayaran == 'SPP') ? 10 : 7 ?>" class="text-center">Tidak ada data
						pembayaran
					</td>
				</tr>
			<?php else: ?>
				<?php $no = 1;
				$total = 0;
				foreach ($payments as $p): ?>
					<tr>
						<td class="text-center"><?= $no++ ?></td>
						<td><?= $p['nama_santri'] ?></td>
						<td class="text-center"><?= $p['identitas_santri'] ?></td>
						<?php if ($jenis_pembayaran == 'SPP'): ?>
							<td class="text-center">
								<?= $p['tanggal_pembayaran'] ? date('F', strtotime($p['tanggal_pembayaran'])) : '-' ?>
							</td>
						<?php endif; ?>
						<td class="text-center">
							<?= $p['tanggal_pembayaran'] ? date('d/m/Y', strtotime($p['tanggal_pembayaran'])) : '-' ?>
						</td>
						<td class="text-center"><?= $p['metode_pembayaran'] ?></td>
						<td class="text-right">Rp <?= number_format($p['jumlah'], 0, ',', '.') ?></td>
						<td class="text-center">
							<span class="status status-<?= strtolower(str_replace(' ', '-', $p['status'])) ?>">
								<?= $p['status'] ?>
							</span>
						</td>
						<?php if ($jenis_pembayaran == 'SPP'): ?>
							<td class="text-center"><?= $p['tahun_ajaran'] ?></td>
							<td class="text-center"><?= $p['semester'] ?></td>
						<?php endif; ?>
						<?php $total += $p['jumlah']; ?>
					</tr>
				<?php endforeach; ?>
				<tr class="total-row">
					<td colspan="<?= ($jenis_pembayaran == 'SPP') ? 6 : 5 ?>" class="text-right">TOTAL</td>
					<td class="text-right">Rp <?= number_format($total, 0, ',', '.') ?></td>
					<td colspan="<?= ($jenis_pembayaran == 'SPP') ? 3 : 1 ?>"></td>
				</tr>
			<?php endif; ?>
		</tbody>
	</table>

	<div class="footer">
		<table class="signature-table">
			<tr>
				<td>
					<p>Bendahara,</p><br><br><br>
					<div class="signature-line"></div>
					<p><strong>Ust. Ahmad Fauzi</strong></p>
					<p>NIP. 19780101</p>
				</td>
				<td>
					<p>Mengetahui,</p>
				</td>
				<td>
					<p>Menyetujui,</p>
					<p>Pengasuh Pondok</p><br><br>
					<div class="signature-line"></div>
					<p><strong>KH. Muhammad Ali</strong></p>
				</td>
			</tr>
		</table>

		<div class="footer-info">
			<p>*) Laporan ini dicetak otomatis oleh sistem keuangan Pondok Pesantren Darul Mu'min</p>
			<p>Valid tanpa tanda tangan basah</p>
		</div>
	</div>
</body>

</html>