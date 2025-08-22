<div class="container mx-auto px-4 py-8">
	<!-- Header -->
	<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 mt-20">
		<div>
			<h1 class="text-3xl font-bold text-gray-800">Kegiatan Pesantren</h1>
			<p class="mt-2 text-gray-600">Daftar seluruh kegiatan yang dilaksanakan di pesantren</p>
		</div>
		<div class="mt-4 md:mt-0">
			<form action="<?= base_url('kegiatan') ?>" method="get">
				<div class="relative">
					<input type="text" name="search" placeholder="Cari kegiatan..."
						value="<?= isset($search_query) ? html_escape($search_query) : '' ?>"
						class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 w-full md:w-64">
					<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
						<svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
							fill="currentColor">
							<path fill-rule="evenodd"
								d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
								clip-rule="evenodd" />
						</svg>
					</div>
					<?php if (isset($jenis_aktif)): ?>
						<input type="hidden" name="jenis" value="<?= html_escape($jenis_aktif) ?>">
					<?php endif; ?>
				</div>
			</form>
		</div>
	</div>

	<!-- Filter -->
	<div class="mb-6 flex flex-wrap gap-2">
		<a href="<?= base_url('kegiatan') ?>"
			class="px-4 py-2 <?= empty($jenis_aktif) ? 'bg-blue-600 text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' ?> rounded-lg text-sm font-medium">
			Semua
		</a>
		<a href="<?= base_url('kegiatan?jenis=rutinitas') ?>"
			class="px-4 py-2 <?= isset($jenis_aktif) && $jenis_aktif == 'rutinitas' ? 'bg-blue-600 text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' ?> rounded-lg text-sm font-medium">
			Rutinitas
		</a>
		<a href="<?= base_url('kegiatan?jenis=pembelajaran') ?>"
			class="px-4 py-2 <?= isset($jenis_aktif) && $jenis_aktif == 'pembelajaran' ? 'bg-blue-600 text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' ?> rounded-lg text-sm font-medium">
			Pembelajaran
		</a>
		<a href="<?= base_url('kegiatan?jenis=ekstrakurikuler') ?>"
			class="px-4 py-2 <?= isset($jenis_aktif) && $jenis_aktif == 'ekstrakurikuler' ? 'bg-blue-600 text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' ?> rounded-lg text-sm font-medium">
			Ekstrakurikuler
		</a>
		<a href="<?= base_url('kegiatan?jenis=khusus') ?>"
			class="px-4 py-2 <?= isset($jenis_aktif) && $jenis_aktif == 'khusus' ? 'bg-blue-600 text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' ?> rounded-lg text-sm font-medium">
			Khusus
		</a>
	</div>

	<!-- Grid Kegiatan -->
	<?php if (!empty($kegiatan)): ?>
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
			<?php foreach ($kegiatan as $item): ?>
				<div
					class="bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
					<div class="relative h-48 overflow-hidden">
						<?php if (!empty($item['gambar'])): ?>
							<img src="<?= base_url('uploads/kegiatan/' . $item['gambar']) ?>"
								alt="<?= html_escape($item['nama_kegiatan']) ?>"
								class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
						<?php else: ?>
							<div class="w-full h-full bg-gray-200 flex items-center justify-center">
								<svg class="w-1/3 h-1/3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
										d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
									</path>
								</svg>
							</div>
						<?php endif; ?>
						<div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
					</div>
					<div class="p-6">
						<div class="flex items-center justify-between mb-2">
							<?php
							$badge_classes = [
								'rutinitas' => 'bg-blue-100 text-blue-800',
								'pembelajaran' => 'bg-green-100 text-green-800',
								'ekstrakurikuler' => 'bg-yellow-100 text-yellow-800',
								'khusus' => 'bg-purple-100 text-purple-800'
							];
							$badge_class = $badge_classes[$item['jenis_kegiatan']] ?? 'bg-gray-100 text-gray-800';
							?>
							<span class="<?= $badge_class ?> text-xs font-semibold px-2.5 py-0.5 rounded">
								<?= ucfirst($item['jenis_kegiatan']) ?>
							</span>
							<span class="text-xs text-gray-500">
								<?= date('d M Y', strtotime($item['tanggal_mulai'])) ?>
							</span>
						</div>
						<h3 class="text-xl font-semibold text-gray-800 mb-2"><?= html_escape($item['nama_kegiatan']) ?></h3>
						<p class="text-gray-600 text-sm mb-4"><?= character_limiter(html_escape($item['deskripsi']), 100) ?>
						</p>
						<div class="flex items-center justify-between">
							<span class="text-xs text-gray-500">
								<i class="fas fa-clock mr-1"></i>
								<?= date('H:i', strtotime($item['waktu_mulai'])) ?> -
								<?= date('H:i', strtotime($item['waktu_selesai'])) ?> WIB
							</span>
							<a href="<?= base_url('detail_kegiatan/' . $item['id']) ?>"
								class="text-blue-600 hover:text-blue-800 text-sm font-medium">
								Lihat Detail →
							</a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php else: ?>
		<div class="bg-white rounded-xl shadow-md p-8 text-center">
			<svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
			</svg>
			<h3 class="mt-2 text-lg font-medium text-gray-900">Tidak ada kegiatan ditemukan</h3>
			<p class="mt-1 text-gray-500">Coba gunakan kata kunci lain atau filter yang berbeda</p>
			<div class="mt-6">
				<a href="<?= base_url('kegiatan') ?>"
					class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
					Tampilkan Semua Kegiatan
				</a>
			</div>
		</div>
	<?php endif; ?>

	<!-- Pagination -->
	<?php if (!empty($pagination)): ?>
		<div class="mt-8 flex justify-center">
			<?= $pagination ?>
		</div>
	<?php endif; ?>
</div>