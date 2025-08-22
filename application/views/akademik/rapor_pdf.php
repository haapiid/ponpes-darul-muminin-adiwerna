<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Rapor Hafalan - <?= $santri['nama'] ?></title>
	<style>
		@page {
			size: A4;
			margin: 20mm;
		}

		body {
			font-family: "Times New Roman", Times, serif;
			line-height: 1.5;
			color: #000;
			font-size: 12pt;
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
			width: 80px;
			height: auto;
		}

		.header .kop {
			border-bottom: 3px double #000;
			padding-bottom: 10px;
			margin-bottom: 10px;
		}

		.header h1 {
			font-size: 16pt;
			margin: 5px 0;
			text-decoration: underline;
			font-weight: bold;
		}

		p.nama_ponpes {
			font-size: 16pt;
			margin: 5px 0;
			font-weight: bold;
		}

		.header h2 {
			font-size: 14pt;
			margin: 5px 0;
			font-weight: bold;
		}

		.header h3 {
			font-size: 10pt;
			margin: 5px 0;
		}

		.santri-info {
			margin: 15px 0;
			width: 100%;
		}

		.santri-info table {
			width: 100%;
			border-collapse: collapse;
		}

		.santri-info td {
			padding: 5px 10px;
			vertical-align: top;
		}

		table.data {
			width: 100%;
			border-collapse: collapse;
			margin: 15px 0;
			page-break-inside: avoid;
		}

		table.data th,
		table.data td {
			border: 1px solid #000;
			padding: 8px;
			text-align: center;
			font-size: 11pt;
		}

		table.data th {
			background-color: #f2f2f2;
			font-weight: bold;
		}

		.footer {
			margin-top: 30px;
			width: 100%;
		}

		.signature {
			float: right;
			text-align: center;
			width: 250px;
		}

		.signature p {
			margin: 50px 0 5px 0;
		}

		.signature .line {
			border-top: 1px solid #000;
			width: 200px;
			margin: 0 auto;
			padding-top: 5px;
		}

		.text-center {
			text-align: center;
		}

		.text-right {
			text-align: right;
		}

		.badge {
			padding: 2px 6px;
			border-radius: 3px;
			font-weight: bold;
			display: inline-block;
		}

		.badge-A {
			background-color: #d1fae5;
			color: #065f46;
			border: 1px solid #065f46;
		}

		.badge-B {
			background-color: #dbeafe;
			color: #1e40af;
			border: 1px solid #1e40af;
		}

		.badge-C {
			background-color: #fef3c7;
			color: #92400e;
			border: 1px solid #92400e;
		}

		.badge-D {
			background-color: #fee2e2;
			color: #991b1b;
			border: 1px solid #991b1b;
		}

		.catatan {
			margin-top: 20px;
			border: 1px solid #000;
			padding: 10px;
			background-color: #f9f9f9;
		}

		.catatan h4 {
			margin: 0 0 5px 0;
			text-decoration: underline;
		}

		.footer-info {
			font-size: 10pt;
			margin-top: 30px;
			text-align: center;
			font-style: italic;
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
		<h1>LAPORAN PERKEMBANGAN HAFALAN AL-QUR'AN</h1>
		<h2>SEMESTER <?= strtoupper($semester_nama) ?> TAHUN <?= $tahun_ajaran ?></h2>
	</div>

	<div class="santri-info">
		<table>
			<tr>
				<td width="15%">Nama Santri</td>
				<td width="35%">: <strong><?= strtoupper($santri['nama']) ?></strong></td>
				<td width="15%">NIS</td>
				<td width="35%">: <?= $santri['nis'] ?></td>
			</tr>
		</table>
	</div>

	<h3 class="text-center">REKAPITULASI SETORAN HAFALAN</h3>
	<table class="data">
		<thead>
			<tr>
				<th width="5%">No</th>
				<th width="10%">Juz</th>
				<th width="20%">Surat</th>
				<th width="15%">Ayat</th>
				<th width="15%">Tanggal Setoran</th>
				<th width="10%">Nilai</th>
				<th width="25%">Catatan Guru</th>
			</tr>
		</thead>
		<tbody>
			<?php if (!empty($hafalan)): ?>
				<?php $no = 1; ?>
				<?php foreach ($hafalan as $item): ?>
					<tr>
						<td><?= $no++ ?></td>
						<td>Juz <?= $item['juz'] ?></td>
						<td>Surat <?= $item['surat'] ?></td>
						<td>Ayat <?= $item['ayat'] ?></td>
						<td><?= date('d/m/Y', strtotime($item['tanggal_setoran'])) ?></td>
						<td>
							<span class="badge badge-<?= $item['nilai'] ?>"><?= $item['nilai'] ?></span>
						</td>
						<td><?= $item['catatan'] ?: '-' ?></td>
					</tr>
				<?php endforeach; ?>
			<?php else: ?>
				<tr>
					<td colspan="7" class="text-center">Belum ada data setoran hafalan</td>
				</tr>
			<?php endif; ?>
		</tbody>
	</table>

	<div class="catatan">
		<h4>EVALUASI DAN CATATAN KHUSUS:</h4>
		<p><?= !empty($catatan) ? nl2br($catatan['catatan']) : 'Tidak ada catatan khusus' ?></p>
	</div>

	<<div class="footer">
		<table width="100%" style="margin-top: 60px; border-collapse: collapse;">
			<tr>
				<td width="33%" style="text-align: center; vertical-align: top;">
					<p>Mengetahui,</p>
					<p>Pengasuh Pondok</p>
					<div style="height: 60px;"></div>
					<div style="border-top: 1px solid #000; width: 80%; margin: 0 auto;"></div>
					<p style="margin-top: 5px;"><strong>Ust. Ahmad Fauzi</strong></p>
					<p>NIP. 19780101</p>
				</td>

				<td width="33%" style="text-align: center; vertical-align: top;">
					<p>Menyetujui,</p>
					<p>Ustadz Pembimbing</p>
					<div style="height: 60px;"></div>
					<div style="border-top: 1px solid #000; width: 80%; margin: 0 auto;"></div>
					<p style="margin-top: 5px;"><strong>Ust. Hafid</strong></p>
					<p>NIP. 19210129</p>
				</td>

				<td width="33%" style="text-align: center; vertical-align: top;">
					<p>Orang Tua/Wali</p>
					<div style="height: 60px;"></div>
					<div style="border-top: 1px solid #000; width: 80%; margin: 0 auto;"></div>
					<p style="margin-top: 5px;"><strong>(_______________________)</strong></p>
				</td>
			</tr>
		</table>

		<div style="margin-top: 30px; text-align: center;">
			<p style="font-size: 10pt; margin-bottom: 5px;">
				*) Keterangan Nilai:
				<span style="font-weight: bold;">A (Sangat Baik)</span> |
				<span style="font-weight: bold;">B (Baik)</span> |
				<span style="font-weight: bold;">C (Cukup)</span> |
				<span style="font-weight: bold;">D (Perlu Bimbingan Khusus)</span>
			</p>
			<p style="font-size: 9pt; font-style: italic; color: #555;">
				Dokumen ini dicetak secara elektronik pada <?= date('d F Y H:i:s') ?> - Valid tanpa tanda tangan
				basah
			</p>
		</div>
		</div>

</body>

</html>