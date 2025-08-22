<!DOCTYPE html>
<html lang="id">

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
			font-size: 11pt;
			color: #000;
			line-height: 1.4;
		}

		.header {
			text-align: center;
			margin-bottom: 10px;
			position: relative;
		}

		.header img.logo {
			position: absolute;
			left: 0;
			top: 0;
			width: 100px;
		}

		.kop {
			border-bottom: 3px double #000;
			padding-bottom: 10px;
			margin-bottom: 10px;
		}

		.nama_ponpes {
			font-size: 16pt;
			font-weight: bold;
			margin: 5px 0;
		}

		.judul-laporan {
			text-align: center;
			font-weight: bold;
			text-decoration: underline;
			font-size: 14pt;
			margin: 10px 0;
		}

		.info-filter {
			margin-bottom: 10px;
			font-size: 10pt;
		}

		.info-filter table {
			width: 100%;
		}

		.info-filter td {
			padding: 4px 6px;
		}

		table.data {
			width: 100%;
			border-collapse: collapse;
			margin-top: 10px;
			font-size: 10pt;
		}

		table.data th,
		table.data td {
			border: 1px solid #000;
			padding: 5px;
			text-align: center;
		}

		.badge {
			padding: 2px 6px;
			border-radius: 5px;
			font-size: 9pt;
			display: inline-block;
		}

		.badge-baru {
			background-color: #dbeafe;
			color: #1e40af;
		}

		.badge-diterima {
			background-color: #dcfce7;
			color: #166534;
		}

		.badge-proses {
			background-color: #fef3c7;
			color: #92400e;
		}

		.footer {
			margin-top: 30px;
			page-break-inside: avoid;
		}

		.signature-table {
			width: 100%;
			text-align: center;
			margin-top: 30px;
			font-size: 10pt;
		}

		.signature-line {
			border-top: 1px solid #000;
			margin: 40px auto 5px;
			width: 70%;
		}

		.footer-info {
			text-align: center;
			font-size: 9pt;
			font-style: italic;
			margin-top: 10px;
		}
	</style>
</head>

<body>
	<div class="header">
		<img src="<?= base_url('assets/logo.png') ?>" alt="Logo" class="logo">
		<div class="kop">
			<h2>YAYASAN DARUL MU'MIN</h2>
			<p class="nama_ponpes">PONDOK PESANTREN DARUL MU'MIN</p>
			<h3>Sekretariat: Gg. Pemuda Pancasila, Ujungrusi, Adiwerna, Kab. Tegal</h3>
			<h3>Email: darulmumin4@gmail.com | WA: 0851-8461-6366</h3>
		</div>
		<div class="judul-laporan">LAPORAN PENDAFTARAN SANTRI</div>
	</div>

	<div class="info-filter">
		<table>
			<tr>
				<td width="20%">Tanggal Cetak</td>
				<td>: <?= $tanggal_cetak ?></td>
			</tr>
			<tr>
				<td>Filter Status</td>
				<td>: <?= $status ? $status : 'Semua Status' ?></td>
			</tr>
			<tr>
				<td>Total Data</td>
				<td>: <?= count($pendaftaran) ?> pendaftar</td>
			</tr>
		</table>
	</div>

	<table class="data">
		<thead>
			<tr>
				<th>No</th>
				<th>No. Pendaftaran</th>
				<th>Nama</th>
				<th>NIK</th>
				<th>Program</th>
				<th>Tanggal Daftar</th>
				<th>Status</th>
			</tr>
		</thead>
		<tbody>
			<?php $no = 1; ?>
			<?php foreach ($pendaftaran as $p): ?>
				<tr>
					<td><?= $no++ ?></td>
					<td>#PMB-<?= date('Y', strtotime($p['created_at'])) ?>-<?= str_pad($p['id'], 4, '0', STR_PAD_LEFT) ?>
					</td>
					<td><?= $p['nama'] ?></td>
					<td><?= $p['nik'] ?></td>
					<td><?= $p['nama_program'] ?></td>
					<td><?= date('d M Y', strtotime($p['created_at'])) ?></td>
					<td>
						<span class="badge <?= $badge_class[$p['status']] ?? '' ?>">
							<?= $p['status'] ?>
						</span>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<div class="footer">
		<table class="signature-table">
			<tr>
				<td>
					<p>Bendahara</p><br><br><br>
					<div class="signature-line"></div>
					<p><strong>Ust. Ahmad Fauzi</strong></p>
				</td>
				<td></td>
				<td>
					<p>Pengasuh Pondok</p><br><br><br>
					<div class="signature-line"></div>
					<p><strong>KH. Muhammad Ali</strong></p>
				</td>
			</tr>
		</table>

		<div class="footer-info">
			<p>*) Laporan ini dicetak otomatis oleh sistem PMB Pondok Pesantren Darul Mu'min</p>
			<p>Valid tanpa tanda tangan basah</p>
		</div>
	</div>
</body>

</html>