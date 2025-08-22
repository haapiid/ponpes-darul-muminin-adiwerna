<!-- application/views/informasi/semua_informasi.php -->
<div class="bg-gray-50 py-8">
	<div class="container mx-auto px-4">
		<!-- Header -->
		<div class="text-center mb-12 mt-20">
			<h1 class="text-3xl font-bold text-gray-800 mb-2">Informasi Terbaru</h1>
			<p class="text-gray-600 max-w-2xl mx-auto">Seluruh agenda dan pengumuman terbaru dari kami</p>
		</div>

		<!-- Filter -->
		<div class="bg-white rounded-lg shadow-md p-6 mb-8">
			<form method="get" class="flex flex-col md:flex-row gap-4">
				<div class="flex-1">
					<input type="text" name="keyword" value="<?= $this->input->get('keyword') ?>" placeholder="Cari informasi..."
						class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
				</div>
				<div class="flex gap-2">
					<select name="jenis" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500">
						<option value="">Semua Jenis</option>
						<option value="agenda" <?= $this->input->get('jenis') == 'agenda' ? 'selected' : '' ?>>Agenda</option>
						<option value="pengumuman" <?= $this->input->get('jenis') == 'pengumuman' ? 'selected' : '' ?>>Pengumuman
						</option>
					</select>
					<button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Filter</button>
					<a href="<?= base_url('pengumuman_agenda') ?>"
						class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">Reset</a>
				</div>
			</form>
		</div>

		<!-- Daftar Informasi -->
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
			<?php if (!empty($informasi)): ?>
				<?php foreach ($informasi as $info): ?>
					<div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
						<div class="p-6">
							<div class="flex items-center mb-3">
								<span class="px-2 py-1 text-xs font-semibold rounded-full 
																		<?= $info->jenis == 'agenda' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' ?>">
									<?= ucfirst($info->jenis) ?>
								</span>
								<span class="ml-auto text-sm text-gray-500">
									<?= date('d M Y', strtotime($info->ditampilkan_mulai)) ?>
								</span>
							</div>

							<h3 class="text-xl font-bold text-gray-800 mb-2"><?= $info->judul ?></h3>

							<div class="flex items-center text-sm text-gray-500 mb-4">
								<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24"
									stroke="currentColor">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
										d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
								</svg>
								<span>
									<?= date('d M Y', strtotime($info->tanggal_mulai)) ?>
									<?php if ($info->tanggal_selesai): ?>
										- <?= date('d M Y', strtotime($info->tanggal_selesai)) ?>
									<?php endif; ?>
								</span>
							</div>

							<p class="text-gray-600 mb-4 line-clamp-3">
								<?= strip_tags(character_limiter($info->isi, 150)) ?>
							</p>

							<div class="flex items-center justify-between">
								<a href="<?= base_url('detail_agenda/' . $info->id) ?>"
									class="text-blue-600 hover:text-blue-800 font-medium">
									Baca Selengkapnya
								</a>

								<?php if ($info->lampiran): ?>
									<span class="text-xs bg-gray-100 px-2 py-1 rounded-full text-gray-500">
										<i class="fas fa-paperclip mr-1"></i> Lampiran
									</span>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			<?php else: ?>
				<div class="col-span-full text-center py-12">
					<svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24"
						stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
							d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
					</svg>
					<h3 class="mt-2 text-lg font-medium text-gray-900">Tidak ada informasi ditemukan</h3>
					<p class="mt-1 text-gray-500">Silakan coba dengan kata kunci atau filter yang berbeda</p>
				</div>
			<?php endif; ?>
		</div>

		<!-- Pagination -->
		<?php if (!empty($pagination)): ?>
			<div class="mt-8 flex justify-center">
				<?= $pagination ?>
			</div>
		<?php endif; ?>
	</div>
</div>
<style>
	.line-clamp-3 {
		display: -webkit-box;
		-webkit-line-clamp: 3;
		-webkit-box-orient: vertical;
		overflow: hidden;
	}

	.pagination {
		display: flex;
		gap: 0.5rem;
	}

	.pagination a,
	.pagination strong {
		padding: 0.5rem 1rem;
		border: 1px solid #d1d5db;
		border-radius: 0.375rem;
		color: #374151;
	}

	.pagination a:hover {
		background-color: #f3f4f6;
	}

	.pagination strong {
		background-color: #3b82f6;
		color: white;
		border-color: #3b82f6;
	}
</style>