<div class="container mx-auto px-4 py-8">
	<!-- Breadcrumb -->
	<nav class="flex mb-6" aria-label="Breadcrumb">
		<ol class="inline-flex items-center space-x-1 md:space-x-2">
			<li class="inline-flex items-center">
				<a href="<?= base_url('kegiatan') ?>"
					class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
					<svg class="w-3 h-3 mr-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
						fill="currentColor" viewBox="0 0 20 20">
						<path
							d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z" />
					</svg>
					Semua Kegiatan
				</a>
			</li>
			<li aria-current="page">
				<div class="flex items-center">
					<svg class="w-3 h-3 mx-1 text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
						fill="none" viewBox="0 0 6 10">
						<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
							stroke-width="2" d="m1 9 4-4-4-4" />
					</svg>
					<span
						class="ml-1 text-sm font-medium text-gray-500 md:ml-2"><?= $kegiatan['nama_kegiatan'] ?></span>
				</div>
			</li>
		</ol>
	</nav>

	<!-- Main Content -->
	<div class="bg-white rounded-xl shadow-md overflow-hidden mt-12">
		<!-- Gambar Kegiatan -->
		<div class="relative h-64 md:h-96 overflow-hidden">
			<?php if (!empty($kegiatan['gambar'])): ?>
				<img src="<?= base_url('uploads/kegiatan/' . $kegiatan['gambar']) ?>"
					alt="<?= $kegiatan['nama_kegiatan'] ?>" class="w-full h-full object-cover">
			<?php else: ?>
				<div class="w-full h-full bg-gray-200 flex items-center justify-center">
					<svg class="w-1/2 h-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
							d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
						</path>
					</svg>
				</div>
			<?php endif; ?>
			<div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
			<div class="absolute bottom-0 left-0 p-6">
				<?php
				$badge_classes = [
					'rutinitas' => 'bg-blue-100 text-blue-800',
					'pembelajaran' => 'bg-green-100 text-green-800',
					'ekstrakurikuler' => 'bg-yellow-100 text-yellow-800',
					'khusus' => 'bg-purple-100 text-purple-800'
				];
				$badge_class = $badge_classes[$kegiatan['jenis_kegiatan']] ?? 'bg-gray-100 text-gray-800';
				?>
				<span class="<?= $badge_class ?> text-xs font-semibold px-2.5 py-0.5 rounded">
					<?= ucfirst($kegiatan['jenis_kegiatan']) ?>
				</span>
				<h1 class="text-3xl md:text-4xl font-bold text-white mt-2"><?= $kegiatan['nama_kegiatan'] ?></h1>
			</div>
		</div>

		<!-- Detail Kegiatan -->
		<div class="p-6 md:p-8">
			<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
				<div class="bg-gray-50 p-4 rounded-lg">
					<h3 class="text-sm font-medium text-gray-500 mb-2">Waktu Pelaksanaan</h3>
					<p class="text-gray-800">
						<?= date('d F Y', strtotime($kegiatan['tanggal_mulai'])) ?>
						<?= $kegiatan['tanggal_selesai'] ? ' - ' . date('d F Y', strtotime($kegiatan['tanggal_selesai'])) : '' ?>
					</p>
					<p class="text-gray-800 mt-1">
						<?= date('H:i', strtotime($kegiatan['waktu_mulai'])) ?> -
						<?= date('H:i', strtotime($kegiatan['waktu_selesai'])) ?> WIB
					</p>
				</div>

				<div class="bg-gray-50 p-4 rounded-lg">
					<h3 class="text-sm font-medium text-gray-500 mb-2">Hari Pelaksanaan</h3>
					<p class="text-gray-800">
						<?= !empty($kegiatan['hari_pelaksanaan']) ? str_replace(',', ', ', ucwords($kegiatan['hari_pelaksanaan'])) : 'Setiap Hari' ?>
					</p>
				</div>

				<div class="bg-gray-50 p-4 rounded-lg">
					<h3 class="text-sm font-medium text-gray-500 mb-2">Peserta</h3>
					<p class="text-gray-800"><?= $kegiatan['peserta'] ?></p>
				</div>
			</div>

			<!-- Deskripsi -->
			<div class="prose max-w-none">
				<h3 class="text-lg font-medium text-gray-900 mb-4">Deskripsi Kegiatan</h3>
				<p class="text-gray-600"><?= nl2br($kegiatan['deskripsi']) ?></p>
			</div>

			<!-- Tombol Kembali -->
			<div class="mt-8">
				<a href="<?= base_url('kegiatan') ?>"
					class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
					<svg class="-ml-1 mr-2 h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg"
						viewBox="0 0 20 20" fill="currentColor">
						<path fill-rule="evenodd"
							d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
							clip-rule="evenodd" />
					</svg>
					Kembali ke Daftar Kegiatan
				</a>
			</div>
		</div>
	</div>
</div>