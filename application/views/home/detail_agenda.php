<div class="px-32 mx-auto py-8 flex flex-col lg:flex-row gap-8">
	<!-- Main Content (2/3 width) -->
	<div class="lg:w-2/3">
		<!-- Judul Informasi -->
		<div class="mb-8 mt-20">
			<div class="flex items-center mb-2">
				<span class="px-3 py-1 text-xs font-semibold rounded-full 
				<?= $informasi->jenis == 'agenda' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' ?>">
					<?= ucfirst($informasi->jenis) ?>
				</span>
				<span class="ml-2 text-sm text-gray-500">
					<?= date('d M Y', strtotime($informasi->ditampilkan_mulai)) ?>
				</span>
			</div>

			<h1 class="text-3xl font-bold text-gray-800 mb-4"><?= $informasi->judul ?></h1>

			<div class="flex items-center text-sm text-gray-500">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
				</svg>
				<span>
					<?= date('d M Y', strtotime($informasi->tanggal_mulai)) ?>
					<?php if ($informasi->tanggal_selesai): ?>
						- <?= date('d M Y', strtotime($informasi->tanggal_selesai)) ?>
					<?php endif; ?>
				</span>
			</div>
		</div>

		<!-- Konten Informasi -->
		<div class="prose max-w-none mb-8">
			<?= $informasi->isi ?>
		</div>

		<!-- Lampiran -->
		<?php if ($informasi->lampiran): ?>
			<div class="border-t border-gray-200 pt-6">
				<h3 class="text-lg font-medium text-gray-900 mb-4">Lampiran</h3>
				<div
					class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-150">
					<?php
					$file_icon = 'fa-file-alt';
					$ext = pathinfo($informasi->lampiran, PATHINFO_EXTENSION);
					if (in_array($ext, ['pdf']))
						$file_icon = 'fa-file-pdf';
					elseif (in_array($ext, ['doc', 'docx']))
						$file_icon = 'fa-file-word';
					elseif (in_array($ext, ['jpg', 'jpeg', 'png']))
						$file_icon = 'fa-file-image';
					?>
					<i class="fas <?= $file_icon ?> text-gray-500 text-2xl mr-4"></i>
					<div class="flex-1 min-w-0">
						<p class="text-sm font-medium text-gray-900 truncate"><?= $informasi->lampiran ?></p>
						<p class="text-sm text-gray-500"><?= strtoupper($ext) ?> file</p>
					</div>
					<a href="<?= base_url('informasi/download/' . $informasi->id) ?>"
						class="ml-4 px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 transition duration-150">
						Download
					</a>
				</div>
			</div>
		<?php endif; ?>

		<!-- Tombol Kembali -->
		<div class="mt-8">
			<a href="<?= base_url('pengumuman_agenda') ?>"
				class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M10 19l-7-7m0 0l7-7m-7 7h18" />
				</svg>
				Kembali ke Daftar Informasi
			</a>
		</div>
	</div>

	<!-- Sidebar (1/3 width) -->
	<div class="lg:w-1/3 mt-12 lg:mt-20">
		<div class="bg-white p-6 rounded-lg shadow-md sticky top-28">
			<h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Informasi Terbaru</h3>

			<?php if (!empty($pengumuman_terbaru)): ?>
				<div class="space-y-4">
					<?php foreach ($pengumuman_terbaru as $pengumuman): ?>
						<div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">
							<a href="<?= base_url('detail_agenda/' . $pengumuman->id) ?>"
								class="block hover:bg-gray-50 p-2 rounded transition duration-150">
								<h4 class="font-medium text-gray-800 hover:text-blue-600 line-clamp-2">
									<?= $pengumuman->judul ?>
								</h4>
								<div class="flex items-center mt-1 text-sm text-gray-500">
									<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none"
										viewBox="0 0 24 24" stroke="currentColor">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
											d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
									</svg>
									<span><?= date('d M Y', strtotime($pengumuman->ditampilkan_mulai)) ?></span>
								</div>
							</a>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="mt-4">
					<a href="<?= base_url('pengumuman_agenda') ?>"
						class="text-sm text-blue-600 hover:text-blue-800 font-medium inline-flex items-center">
						Lihat Semua Informasi
						<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24"
							stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
						</svg>
					</a>
				</div>
			<?php else: ?>
				<div class="text-center py-4 text-gray-500">
					<p>Tidak ada informasi terbaru</p>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>