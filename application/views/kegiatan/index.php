<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
	<div>
		<h1 class="text-3xl font-bold text-gray-800"><?= $title ?></h1>
		<p class="mt-2 text-gray-600">Kelola semua kegiatan pesantren</p>
	</div>
	<div class="mt-4 md:mt-0">
		<a href="<?= base_url('kegiatan/create') ?>"
			class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200">
			<i class="fas fa-plus mr-2"></i> Tambah Kegiatan
		</a>
	</div>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
	<div class="overflow-x-auto">
		<table class="min-w-full divide-y divide-gray-200">
			<thead class="bg-gray-50">
				<tr>
					<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						No</th>
					<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						Nama Kegiatan</th>
					<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						Jenis</th>
					<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						Tanggal</th>
					<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						Waktu</th>
					<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						Peserta</th>
					<th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
						Aksi</th>
				</tr>
			</thead>
			<tbody class="bg-white divide-y divide-gray-200">
				<?php $no = 1; ?>
				<?php foreach ($kegiatan as $item): ?>
					<tr class="hover:bg-gray-50">
						<td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= $no++ ?>
						</td>
						<td class="px-6 py-4">
							<div class="flex items-center">
								<?php if ($item['gambar']): ?>
									<div class="flex-shrink-0 h-10 w-10">
										<img class="h-10 w-10 rounded-full object-cover"
											src="<?= base_url('uploads/kegiatan/' . $item['gambar']) ?>"
											alt="<?= $item['nama_kegiatan'] ?>">
									</div>
								<?php endif; ?>
								<div class="ml-4">
									<div class="text-sm font-medium text-gray-900"><?= $item['nama_kegiatan'] ?>
									</div>
									<div class="text-sm text-gray-500">
										<?= character_limiter($item['deskripsi'], 30) ?>
									</div>
								</div>
							</div>
						</td>
						<td class="px-6 py-4 whitespace-nowrap">
							<?php
							$jenis_class = [
								'rutinitas' => 'bg-blue-100 text-blue-800',
								'pembelajaran' => 'bg-green-100 text-green-800',
								'ekstrakurikuler' => 'bg-yellow-100 text-yellow-800',
								'khusus' => 'bg-purple-100 text-purple-800'
							];
							?>
							<span
								class="px-2 py-1 text-xs font-semibold rounded-full <?= $jenis_class[$item['jenis_kegiatan']] ?>">
								<?= ucfirst($item['jenis_kegiatan']) ?>
							</span>
						</td>
						<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
							<?= date('d M Y', strtotime($item['tanggal_mulai'])) ?>
							<?= $item['tanggal_selesai'] ? ' - ' . date('d M Y', strtotime($item['tanggal_selesai'])) : '' ?>
						</td>
						<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
							<?= date('H:i', strtotime($item['waktu_mulai'])) ?> -
							<?= date('H:i', strtotime($item['waktu_selesai'])) ?>
						</td>
						<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $item['peserta'] ?></td>
						<td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
							<div class="flex justify-end space-x-2">
								<a href="<?= base_url('kegiatan/edit/' . $item['id']) ?>"
									class="text-yellow-600 hover:text-yellow-900" title="Edit">
									<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
										viewBox="0 0 24 24" stroke="currentColor">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
											d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
									</svg>
								</a>
								<a href="<?= base_url('kegiatan/delete/' . $item['id']) ?>"
									class="text-red-600 hover:text-red-900" title="Hapus"
									onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
									<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
										viewBox="0 0 24 24" stroke="currentColor">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
											d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
									</svg>
								</a>
							</div>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>