<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
	<div>
		<h1 class="text-3xl font-bold text-gray-900">Manajemen Pendaftaran</h1>
		<p class="mt-2 text-sm text-gray-600">Kelola data pendaftaran santri baru Ponpes Darul Mu'min</p>
	</div>
	<div class="mt-4 md:mt-0 flex space-x-3">
		<a href="<?= base_url('pendaftaran/tambah') ?>"
			class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
			<svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24"
				stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
			</svg>
			Tambah Pendaftaran
		</a>
		<a href="<?= base_url('pendaftaran/cetak') ?>" target="_blank"
			class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all duration-200">
			<svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24"
				stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
			</svg>
			Cetak Data
		</a>
	</div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
	<div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition-shadow duration-300">
		<div class="flex items-center">
			<div class="p-3 rounded-full bg-blue-100 text-blue-600">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
				</svg>
			</div>
			<div class="ml-4">
				<h3 class="text-sm font-medium text-gray-500">Total Pendaftar</h3>
				<p class="text-2xl font-semibold text-gray-900"><?= $total_pendaftar ?></p>
				<p class="text-xs text-green-500 mt-1">+8.5% dari bulan lalu</p>
			</div>
		</div>
	</div>

	<div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition-shadow duration-300">
		<div class="flex items-center">
			<div class="p-3 rounded-full bg-green-100 text-green-600">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
				</svg>
			</div>
			<div class="ml-4">
				<h3 class="text-sm font-medium text-gray-500">Diterima</h3>
				<p class="text-2xl font-semibold text-gray-900"><?= $total_diterima ?></p>
				<p class="text-xs text-green-500 mt-1">
					<?= $total_pendaftar > 0 ? round(($total_diterima / $total_pendaftar) * 100) : 0 ?>% dari total
				</p>
			</div>
		</div>
	</div>

	<div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition-shadow duration-300">
		<div class="flex items-center">
			<div class="p-3 rounded-full bg-green-100 text-green-600">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
				</svg>
			</div>
			<div class="ml-4">
				<h3 class="text-sm font-medium text-gray-500">Santri Baru</h3>
				<p class="text-2xl font-semibold text-gray-900"><?= $total_proses ?></p>
				<p class="text-xs text-green-500 mt-1">
					<?= $total_pendaftar > 0 ? round(($total_proses / $total_pendaftar) * 100) : 0 ?>% dari total
				</p>
			</div>
		</div>
	</div>
</div>

<form method="get" action="<?= base_url('pendaftaran/index') ?>"
	class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
	<div class="w-full md:w-64">
		<div class="relative">
			<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none"
					viewBox="0 0 24 24" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
				</svg>
			</div>
			<input type="text" name="keyword" value="<?= html_escape($keyword ?? '') ?>"
				class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200"
				placeholder="Cari pendaftar...">
		</div>
	</div>

	<div class="flex items-center space-x-3">
		<select name="status"
			class="block w-full md:w-48 pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 rounded-lg sm:text-sm transition duration-200">
			<option value="Semua" <?= ($status_filter ?? '') === 'Semua' ? 'selected' : '' ?>>Semua Status</option>
			<option value="Baru" <?= ($status_filter ?? '') === 'Baru' ? 'selected' : '' ?>>Baru</option>
			<option value="Diterima" <?= ($status_filter ?? '') === 'Diterima' ? 'selected' : '' ?>>Diterima</option>
			<option value="Proses Tes" <?= ($status_filter ?? '') === 'Proses Tes' ? 'selected' : '' ?>>Proses Tes
			</option>
		</select>

		<button type="submit"
			class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
			Cari
		</button>

		<!-- Tombol reset -->
		<a href="<?= base_url('pendaftaran/index') ?>"
			class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg shadow-sm text-gray-700 bg-white hover:bg-gray-100 transition-all duration-200">
			Reset
		</a>
	</div>
</form>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
	<div class="overflow-x-auto">
		<table class="min-w-full divide-y divide-gray-200">
			<thead class="bg-gray-50">
				<tr>
					<th scope="col"
						class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						No. Pendaftaran
					</th>
					<th scope="col"
						class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						Nama Calon Santri
					</th>
					<th scope="col"
						class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						Program
					</th>
					<th scope="col"
						class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						Tanggal Daftar
					</th>
					<th scope="col"
						class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						Status
					</th>
					<th scope="col"
						class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
						Aksi
					</th>
				</tr>
			</thead>
			<tbody class="bg-white divide-y divide-gray-200">
				<?php foreach ($pendaftaran as $p): ?>
					<tr class="hover:bg-gray-50 transition-colors duration-150">
						<td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
							#PMB-<?= date('Y', strtotime($p['created_at'])) ?>-<?= str_pad($p['id'], 4, '0', STR_PAD_LEFT) ?>
						</td>
						<td class="px-6 py-4 whitespace-nowrap">
							<div class="flex items-center">
								<div class="flex-shrink-0 h-10 w-10">
									<img class="h-10 w-10 rounded-full object-cover"
										src="<?= base_url('uploads/pendaftaran/foto/' . $p['foto']) ?>"
										alt="<?= $p['nama'] ?>"
										onerror="this.src='<?= base_url('assets/img/default-avatar.png') ?>'">
								</div>
								<div class="ml-4">
									<div class="text-sm font-medium text-gray-900"><?= $p['nama'] ?></div>
									<div class="text-sm text-gray-500">NIK: <?= $p['nik'] ?></div>
								</div>
							</div>
						</td>
						<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
							<?= $p['nama_program'] ?>
						</td>
						<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
							<?= date('d M Y', strtotime($p['created_at'])) ?>
						</td>
						<td class="px-6 py-4 whitespace-nowrap">
							<?php
							$status_class = [
								'Baru' => 'bg-blue-100 text-blue-800',
								'Diterima' => 'bg-green-100 text-green-800',
							];
							?>
							<span
								class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $status_class[$p['status']] ?? 'bg-gray-100 text-gray-800' ?>">
								<?= $p['status'] ?>
							</span>
						</td>
						<td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
							<div class="flex justify-end space-x-3">
								<a href="<?= base_url('pendaftaran/detail/' . $p['id']) ?>"
									class="text-blue-600 hover:text-blue-900 transition-colors duration-200">
									<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
										viewBox="0 0 24 24" stroke="currentColor">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
											d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
											d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
									</svg>
								</a>
								<a href="<?= base_url('pendaftaran/edit/' . $p['id']) ?>"
									class="text-indigo-600 hover:text-indigo-900 transition-colors duration-200">
									<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
										viewBox="0 0 24 24" stroke="currentColor">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
											d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
									</svg>
								</a>
								<a href="<?= base_url('pendaftaran/hapus/' . $p['id']) ?>"
									class="text-red-600 hover:text-red-900 transition-colors duration-200"
									onclick="return confirm('Apakah Anda yakin ingin menghapus pendaftaran ini?')">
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

	<div
		class="bg-white px-4 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between border-t border-gray-200 sm:px-6">
		<div class="text-sm text-gray-700 mb-2 sm:mb-0">
			Menampilkan <span class="font-medium"><?= $from ?></span> sampai <span
				class="font-medium"><?= $to ?></span>
			dari <span class="font-medium"><?= $total_filtered ?></span> data
		</div>
		<div>
			<?= $pagination ?>
		</div>
	</div>


</div>