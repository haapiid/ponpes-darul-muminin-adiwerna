<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
	<div>
		<h1 class="text-3xl font-bold text-gray-900">Manajemen Pembayaran</h1>
		<p class="mt-2 text-sm text-gray-600">Kelola Data Pembayaran Santri (Pendaftaran, Daftar Ulang, dan SPP)</p>
	</div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
	<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
		<div class="flex items-center">
			<div class="p-3 rounded-lg bg-blue-50 text-blue-600">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
				</svg>
			</div>
			<div class="ml-4">
				<h3 class="text-sm font-medium text-gray-500">Total Pendaftaran</h3>
				<p class="text-2xl font-semibold text-gray-900">Rp
					<?= number_format($total_pendaftaran, 0, ',', '.') ?>
				</p>
				<p class="text-xs text-gray-500 mt-1">Tahun ini</p>
			</div>
		</div>
	</div>

	<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
		<div class="flex items-center">
			<div class="p-3 rounded-lg bg-green-50 text-green-600">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
				</svg>
			</div>
			<div class="ml-4">
				<h3 class="text-sm font-medium text-gray-500">Total Daftar Ulang</h3>
				<p class="text-2xl font-semibold text-gray-900">Rp
					<?= number_format($total_daftar_ulang, 0, ',', '.') ?>
				</p>
				<p class="text-xs text-gray-500 mt-1">Semester ini</p>
			</div>
		</div>
	</div>

	<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
		<div class="flex items-center">
			<div class="p-3 rounded-lg bg-green-50 text-green-600">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
				</svg>
			</div>
			<div class="ml-4">
				<h3 class="text-sm font-medium text-gray-500">SPP Lunas</h3>
				<p class="text-2xl font-semibold text-gray-900"><?= $paid_count ?> Santri</p>
				<p class="text-xs text-green-500 mt-1">Terima kasih telah menyelesaikan pembayaran</p>
			</div>
		</div>
	</div>

</div>

<div class="border-b border-gray-200 mb-6">
	<nav class="-mb-px flex space-x-8">
		<a href="<?= base_url('pembayaran?jenis=Pendaftaran') ?>" id="tab-pendaftaran"
			class="<?= $this->input->get('jenis') == 'Pendaftaran' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200">
			<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 inline" fill="none" viewBox="0 0 24 24"
				stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
			</svg>
			Biaya Pendaftaran (Rp 50,000)
		</a>
		<a href="<?= base_url('pembayaran?jenis=Daftar Ulang') ?>" id="tab-daftar-ulang"
			class="<?= ($this->input->get('jenis') == 'Daftar Ulang' || !$this->input->get('jenis')) ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200">
			<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 inline" fill="none" viewBox="0 0 24 24"
				stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
			</svg>
			Biaya Daftar Ulang (Rp 800,000)
		</a>
		<a href="<?= base_url('pembayaran?jenis=SPP') ?>" id="tab-spp"
			class="<?= $this->input->get('jenis') == 'SPP' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200">
			<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 inline" fill="none" viewBox="0 0 24 24"
				stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
			</svg>
			Biaya SPP (Rp 400,000)
		</a>
	</nav>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6 p-6">
	<?php if ($this->input->get('jenis') == 'SPP'): ?>
		<div class="grid grid-cols-1 md:grid-cols-4 gap-4">
			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Tahun Ajaran</label>
				<select name="tahun_ajaran" onchange="updateFilters()"
					class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
					<option value="">Semua Tahun</option>
					<?php foreach ($tahun_ajaran_options as $year): ?>
						<option value="<?= $year ?>" <?= $this->input->get('tahun_ajaran') == $year ? 'selected' : '' ?>>
							<?= $year ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Bulan</label>
				<select name="bulan" onchange="updateFilters()"
					class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
					<option value="">Semua Bulan</option>
					<?php for ($i = 1; $i <= 12; $i++): ?>
						<option value="<?= $i ?>" <?= $this->input->get('bulan') == $i ? 'selected' : '' ?>>
							<?= date('F', mktime(0, 0, 0, $i, 1)) ?>
						</option>
					<?php endfor; ?>
				</select>
			</div>
			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Semester</label>
				<select name="semester" onchange="updateFilters()"
					class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
					<option value="">Semua Semester</option>
					<option value="Ganjil" <?= $this->input->get('semester') == 'Ganjil' ? 'selected' : '' ?>>Ganjil
					</option>
					<option value="Genap" <?= $this->input->get('semester') == 'Genap' ? 'selected' : '' ?>>Genap</option>
				</select>
			</div>
			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
				<select name="status" onchange="updateFilters()"
					class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
					<option value="">Semua Status</option>
					<option value="Lunas" <?= $this->input->get('status') == 'Lunas' ? 'selected' : '' ?>>Lunas</option>
					<option value="Menunggu Validasi" <?= $this->input->get('status') == 'Menunggu Validasi' ? 'selected' : '' ?>>Menunggu Validasi</option>
					<option value="Belum Lunas" <?= $this->input->get('status') == 'Belum Lunas' ? 'selected' : '' ?>>Belum
						Lunas</option>
					<option value="Ditolak" <?= $this->input->get('status') == 'Ditolak' ? 'selected' : '' ?>>Ditolak
					</option>
				</select>
			</div>
		</div>
	<?php else: ?>
		<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Tahun Ajaran</label>
				<select name="tahun_ajaran" onchange="updateFilters()"
					class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
					<option value="">Semua Tahun</option>
					<?php foreach ($tahun_ajaran_options as $year): ?>
						<option value="<?= $year ?>" <?= $this->input->get('tahun_ajaran') == $year ? 'selected' : '' ?>>
							<?= $year ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Semester</label>
				<select name="semester" onchange="updateFilters()"
					class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
					<option value="">Semua Semester</option>
					<option value="Ganjil" <?= $this->input->get('semester') == 'Ganjil' ? 'selected' : '' ?>>Ganjil
					</option>
					<option value="Genap" <?= $this->input->get('semester') == 'Genap' ? 'selected' : '' ?>>Genap</option>
				</select>
			</div>
			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
				<select name="status" onchange="updateFilters()"
					class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
					<option value="">Semua Status</option>
					<option value="Lunas" <?= $this->input->get('status') == 'Lunas' ? 'selected' : '' ?>>Lunas</option>
					<option value="Menunggu Validasi" <?= $this->input->get('status') == 'Menunggu Validasi' ? 'selected' : '' ?>>Menunggu Validasi</option>
					<option value="Belum Lunas" <?= $this->input->get('status') == 'Belum Lunas' ? 'selected' : '' ?>>Belum
						Lunas</option>
					<option value="Ditolak" <?= $this->input->get('status') == 'Ditolak' ? 'selected' : '' ?>>Ditolak
					</option>
				</select>
			</div>
		</div>
	<?php endif; ?>
	<?php
	$query_string = http_build_query([
		'jenis' => $this->input->get('jenis'),
		'tahun_ajaran' => $this->input->get('tahun_ajaran'),
		'semester' => $this->input->get('semester'),
		'bulan' => $this->input->get('bulan'),
		'status' => $this->input->get('status'),
	]);
	?>
	<div class="mt-6 text-right">
		<a href="<?= base_url('pembayaran/cetak_pdf?' . $query_string) ?>" target="_blank"
			class="inline-block px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg shadow hover:bg-green-700 transition">
			Cetak Data
		</a>
	</div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
	<div class="flex flex-col md:flex-row md:items-center md:justify-between px-6 py-4 border-b border-gray-200">
		<div class="mb-4 md:mb-0">
			<h3 class="text-lg font-medium text-gray-900">
				<?php
				if ($this->input->get('jenis') == 'Pendaftaran') {
					echo 'Biaya Pendaftaran';
				} elseif ($this->input->get('jenis') == 'Daftar Ulang') {
					echo 'Biaya Daftar Ulang';
				} else {
					echo 'Biaya SPP';
				}
				?>
			</h3>
			<p class="text-sm text-gray-500">Total <?= count($payments) ?> Pembayaran Ditemukan</p>
		</div>
		<div class="flex items-center space-x-3">
			<div class="relative">
				<input type="text" id="search-input" placeholder="Cari santri..."
					class="block w-full md:w-64 pl-10 pr-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 absolute left-3 top-2.5 text-gray-400"
					fill="none" viewBox="0 0 24 24" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
				</svg>
			</div>
			<?php if ($this->input->get('jenis') == 'SPP'): ?>
				<a href="<?= base_url('pembayaran/cron_generate_spp?token=rahasia123') ?>"
					class="inline-flex items-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow-sm transition duration-200">
					+ Generate SPP Bulanan
				</a>
			<?php endif; ?>
		</div>
	</div>

	<div class="overflow-x-auto">
		<table class="min-w-full divide-y divide-gray-200">
			<thead class="bg-gray-50">
				<tr>
					<th scope="col"
						class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						No.
					</th>
					<th scope="col"
						class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						Santri
					</th>
					<?php if ($this->input->get('jenis') == 'SPP'): ?>
						<th scope="col"
							class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
							Bulan/Tahun
						</th>
					<?php endif; ?>
					<th scope="col"
						class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						Tanggal Pembayaran
					</th>
					<th scope="col"
						class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						Metode
					</th>
					<th scope="col"
						class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						Jumlah
					</th>
					<th scope="col"
						class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						Status
					</th>
					<th scope="col"
						class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
						Bukti
					</th>
					<th scope="col"
						class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
						Aksi
					</th>
				</tr>
			</thead>
			<tbody class="bg-white divide-y divide-gray-200">
				<?php if (empty($payments)): ?>
					<tr>
						<td colspan="<?= ($this->input->get('jenis') == 'SPP') ? '9' : '8' ?>"
							class="px-6 py-4 text-center text-sm text-gray-500">
							Tidak ada pembayaran ditemukan
						</td>
					</tr>
				<?php else: ?>
					<?php foreach ($payments as $index => $payment): ?>
						<?php
						$nama = $payment['nama_santri'] ?? 'N/A';
						$nik = $payment['identitas_santri'] ?? '-';
						?>
						<tr class="hover:bg-gray-50 transition-colors duration-150">
							<td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
								<?= $index + 1 ?>
							</td>
							<td class="px-6 py-4 whitespace-nowrap">
								<div class="flex items-center">
									<div
										class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
										<span class="text-blue-600 font-medium"><?= substr($nama, 0, 1) ?></span>
									</div>
									<div class="ml-4">
										<div class="text-sm font-medium text-gray-900"><?= $nama ?></div>
										<div class="text-sm text-gray-500"><?= $nik ?></div>
									</div>
								</div>
							</td>
							<?php if ($this->input->get('jenis') == 'SPP'): ?>
								<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
									<?= $payment['paid_at'] ? date('F Y', strtotime($payment['paid_at'])) : 'Belum Bayar' ?>
								</td>
							<?php endif; ?>
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
								<?= $payment['paid_at'] ? date('d M Y', strtotime($payment['paid_at'])) : 'Belum Bayar' ?>
							</td>
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
								<?= $payment['metode_pembayaran'] ?>
							</td>
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
								Rp
								<?= $payment['jenis_pembayaran'] == 'SPP' ? number_format(400000, 0, ',', '.') : number_format($payment['jumlah'], 0, ',', '.') ?>
							</td>
							<td class="px-6 py-4 whitespace-nowrap">
								<?php if ($payment['status'] == 'Lunas'): ?>
									<span
										class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
										Lunas
									</span>
								<?php elseif ($payment['status'] == 'Menunggu Validasi'): ?>
									<span
										class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
										Menunggu Validasi
									</span>
								<?php elseif ($payment['status'] == 'Ditolak'): ?>
									<span
										class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
										Ditolak
									</span>
								<?php else: ?>
									<span
										class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
										Belum Lunas
									</span>
								<?php endif; ?>
							</td>
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
								<?php if (!empty($payment['bukti_pembayaran'])): ?>
									<a href="<?= base_url('uploads/bukti_pembayaran/' . $payment['bukti_pembayaran']) ?>"
										target="_blank" class="text-blue-600 hover:text-blue-800">
										Lihat Bukti
									</a>
								<?php else: ?>
									<span class="text-gray-400">-</span>
								<?php endif; ?>
							</td>
							<td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
								<div class="flex justify-end space-x-2">
									<a href="<?= base_url('pembayaran/cetak_kwitansi/' . $payment['id']) ?>"
										target="_blank"
										class="text-purple-600 hover:text-purple-900 p-1 rounded-full hover:bg-purple-50 transition-colors duration-200"
										title="Cetak Kwitansi">
										<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
											viewBox="0 0 24 24" stroke="currentColor">
											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
												d="M9 17v-2a4 4 0 118 0v2m-4-4a4 4 0 10-8 0v2m2-6h8m-8-4h8M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
										</svg>
									</a>
									<?php if ($payment['status'] == 'Menunggu Validasi'): ?>
										<a href="javascript:void(0);"
											onclick="validatePayment(<?= $payment['id'] ?>, 'approve', '<?= $payment['jenis_pembayaran'] ?>')"
											class="text-green-600 hover:text-green-900 p-1 rounded-full hover:bg-green-50 transition-colors duration-200"
											title="Setujui">
											<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
												viewBox="0 0 24 24" stroke="currentColor">
												<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
													d="M5 13l4 4L19 7" />
											</svg>
										</a>
										<a href="javascript:void(0);"
											onclick="validatePayment(<?= $payment['id'] ?>, 'reject', '<?= $payment['jenis_pembayaran'] ?>')"
											class="text-red-600 hover:text-red-900 p-1 rounded-full hover:bg-red-50 transition-colors duration-200"
											title="Tolak">
											<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
												viewBox="0 0 24 24" stroke="currentColor">
												<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
													d="M6 18L18 6M6 6l12 12" />
											</svg>
										</a>
									<?php endif; ?>
									<a href="javascript:void(0);"
										class="text-yellow-600 hover:text-yellow-900 p-1 rounded-full hover:bg-yellow-50 transition-colors duration-200 open-edit-modal"
										data-id="<?= $payment['id'] ?>" data-tahun="<?= $payment['tahun_ajaran'] ?>"
										data-semester="<?= $payment['semester'] ?? '' ?>"
										data-bulan="<?= $payment['paid_at'] ? date('m', strtotime($payment['paid_at'])) : '' ?>"
										data-jenis="<?= $payment['jenis_pembayaran'] ?>"
										data-santri="<?= $payment['santri_id'] ?>"
										data-metode="<?= $payment['metode_pembayaran'] ?? '' ?>"
										data-tanggal="<?= $payment['tanggal_pembayaran'] ?? '' ?>"
										data-jumlah="<?= $payment['jumlah'] ?? '' ?>"
										data-status="<?= $payment['status'] ?? '' ?>"
										data-bukti="<?= $payment['bukti_pembayaran'] ?? '' ?>">

										<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
											viewBox="0 0 24 24" stroke="currentColor">
											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5
			m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
										</svg>
									</a>
									<a href="<?= base_url('pembayaran/hapus/' . $payment['id']) ?>"
										class="text-red-600 hover:text-red-900 p-1 rounded-full hover:bg-red-50 transition-colors duration-200"
										onclick="return confirm('Apakah Anda yakin ingin menghapus pembayaran ini?')">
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
				<?php endif; ?>
			</tbody>
		</table>
	</div>

	<div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6 rounded-b-xl">
		<div class="flex-1 flex justify-between sm:hidden">
			<?php if ($pagination): ?>
				<?= $pagination ?>
			<?php endif; ?>
		</div>
		<div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
			<div>
				<p class="text-sm text-gray-700">
					Menampilkan <span class="font-medium"><?= $page * 10 + 1 ?></span> sampai
					<span class="font-medium"><?= min(($page + 1) * 10, $total_rows) ?></span> dari
					<span class="font-medium"><?= $total_rows ?></span> hasil
				</p>
			</div>
			<div>
				<?php if ($pagination): ?>
					<?= $pagination ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<div class="fixed z-[999] inset-0 overflow-y-auto hidden" id="validation-modal" aria-labelledby="modal-title"
	role="dialog" aria-modal="true">
	<div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
		<div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
		<span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
		<div
			class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
			<div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
				<h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="validation-modal-title">
					Validasi Pembayaran
				</h3>
				<form id="validation-form" method="POST">
					<input type="hidden" name="payment_id" id="validation-payment-id">
					<input type="hidden" name="jenis" id="jenis-payment">
					<input type="hidden" name="action" id="validation-action">

					<div id="reject-reason-field" class="hidden mb-4">
						<label for="reject-reason" class="block text-sm font-medium text-gray-700 mb-1">Alasan
							Penolakan</label>
						<textarea name="reject_reason" id="reject-reason" rows="3"
							class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200"></textarea>
					</div>

					<div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
						<button type="submit"
							class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-500 text-base font-medium text-white hover:from-blue-700 hover:to-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:col-start-2 sm:text-sm transition-all duration-200">
							Konfirmasi
						</button>
						<button type="button" onclick="closeValidationModal()"
							class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:col-start-1 sm:text-sm transition-all duration-200">
							Batal
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<!-- Payment Modal -->
<div class="fixed z-[999] inset-0 overflow-y-auto hidden" id="payment-modal" aria-labelledby="modal-title" role="dialog"
	aria-modal="true">
	<div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
		<div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
		<span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
		<div
			class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
			<div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
				<h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
					<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 inline mr-2" fill="none"
						viewBox="0 0 24 24" stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
							d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
					</svg>
					Tambah Pembayaran Baru
				</h3>
				<form action="<?= base_url('pembayaran/tambah') ?>" method="POST" enctype="multipart/form-data">
					<div class="grid grid-cols-1 gap-y-4">
						<div class="grid grid-cols-2 gap-4">
							<div>
								<label class="block text-sm font-medium text-gray-700 mb-1">Tahun Ajaran</label>
								<select name="tahun_ajaran" required
									class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
									<option value="">Pilih Tahun</option>
									<?php foreach ($tahun_ajaran_options as $year): ?>
										<option value="<?= $year ?>"><?= $year ?></option>
									<?php endforeach; ?>
								</select>
							</div>
							<div>
								<label class="block text-sm font-medium text-gray-700 mb-1">Semester</label>
								<select name="semester" required
									class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
									<option value="Ganjil">Ganjil</option>
									<option value="Genap">Genap</option>
								</select>
							</div>
						</div>

						<div id="bulan-field" class="hidden">
							<label class="block text-sm font-medium text-gray-700 mb-1">Bulan</label>
							<select name="bulan"
								class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
								<?php for ($i = 1; $i <= 12; $i++): ?>
									<option value="<?= $i ?>" <?= date('m') == $i ? 'selected' : '' ?>>
										<?= date('F', mktime(0, 0, 0, $i, 1)) ?>
									</option>
								<?php endfor; ?>
							</select>
						</div>

						<div>
							<label class="block text-sm font-medium text-gray-700 mb-1">Jenis Pembayaran</label>
							<select name="jenis_pembayaran" id="payment-type" required
								class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
								<option value="">Pilih Jenis Pembayaran</option>
								<option value="Pendaftaran">Pendaftaran</option>
								<option value="Daftar Ulang">Daftar Ulang</option>
								<option value="SPP">SPP</option>
							</select>
						</div>

						<div>
							<label class="block text-sm font-medium text-gray-700 mb-1">Santri</label>
							<select name="santri_id" id="santri-select" required
								class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
								<option value="">Pilih Santri</option>
								<?php foreach ($santri_options as $santri): ?>
									<option value="<?= $santri['id'] ?>"><?= $santri['nama'] ?>
										(<?= $santri['nis'] ?>)</option>
								<?php endforeach; ?>
							</select>
						</div>

						<div>
							<label class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran</label>
							<select name="metode_pembayaran" required
								class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
								<option value="Tunai">Tunai</option>
								<option value="Transfer Bank">Transfer Bank</option>
								<option value="E-Wallet">E-Wallet</option>
							</select>
						</div>

						<div>
							<label class="block text-sm font-medium text-gray-700 mb-1">Tanggal
								Pembayaran</label>
							<input type="date" name="tanggal_pembayaran" required
								class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200"
								value="<?= date('Y-m-d') ?>">
						</div>

						<div>
							<label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
							<input type="hidden" name="jumlah" id="jumlah">
							<input type="text" id="jumlah_display" readonly
								class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm bg-gray-100 text-sm"
								value="Rp 0">
						</div>

						<div>
							<label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
							<select name="status" required
								class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
								<option value="Lunas">Lunas</option>
								<option value="Menunggu Validasi">Menunggu Validasi</option>
								<option value="Belum Lunas">Belum Lunas</option>
								<option value="Ditolak">Ditolak</option>
							</select>
						</div>

						<div id="bukti-field">
							<label class="block text-sm font-medium text-gray-700 mb-1">Bukti Pembayaran</label>
							<input type="file" name="bukti_pembayaran"
								class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
							<p class="mt-1 text-sm text-gray-500">Upload bukti pembayaran (jika ada)</p>
						</div>
					</div>
					<div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
						<button type="submit"
							class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-500 text-base font-medium text-white hover:from-blue-700 hover:to-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:col-start-2 sm:text-sm transition-all duration-200">
							<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
								viewBox="0 0 24 24" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
									d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
							</svg>
							Simpan Pembayaran
						</button>
						<button type="button" onclick="closeModal()"
							class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:col-start-1 sm:text-sm transition-all duration-200">
							Batal
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<script>
	function openModal() {
		document.getElementById('payment-modal').classList.remove('hidden');
	}

	function closeModal() {
		document.getElementById('payment-modal').classList.add('hidden');
	}

	function openValidationModal() {
		document.getElementById('validation-modal').classList.remove('hidden');
	}

	function closeValidationModal() {
		document.getElementById('validation-modal').classList.add('hidden');
	}

	function validatePayment(paymentId, action, jenis) {
		const baseUrl = '<?= base_url("administrator/validasi_pembayaran/") ?>';
		document.getElementById('validation-payment-id').value = paymentId;
		document.getElementById('validation-action').value = action;
		document.getElementById('jenis-payment').value = jenis;

		if (action === 'reject') {
			document.getElementById('reject-reason-field').classList.remove('hidden');
			document.getElementById('validation-modal-title').textContent = 'Tolak Pembayaran';
		} else {
			document.getElementById('reject-reason-field').classList.add('hidden');
			document.getElementById('validation-modal-title').textContent = 'Setujui Pembayaran';
		}

		document.getElementById('validation-form').action = baseUrl + action + '/' + paymentId + '/' + jenis;
		openValidationModal();
	}


	window.addEventListener('click', function (event) {
		if (event.target === document.getElementById('payment-modal')) {
			closeModal();
		}
		if (event.target === document.getElementById('validation-modal')) {
			closeValidationModal();
		}
	});

	function updateFilters() {
		const params = new URLSearchParams(window.location.search);
		const jenis = params.get('jenis') || 'Daftar Ulang';

		const tahun_ajaran = document.querySelector('select[name="tahun_ajaran"]').value;
		const semester = document.querySelector('select[name="semester"]').value;
		const status = document.querySelector('select[name="status"]').value;
		const bulan = document.querySelector('select[name="bulan"]')?.value;

		let url = `<?= base_url('pembayaran') ?>?jenis=${jenis}`;

		if (tahun_ajaran) url += `&tahun_ajaran=${tahun_ajaran}`;
		if (semester) url += `&semester=${semester}`;
		if (status) url += `&status=${status}`;
		if (bulan) url += `&bulan=${bulan}`;

		window.location.href = url;
	}

	document.getElementById('search-input').addEventListener('keyup', function (e) {
		if (e.key === 'Enter') {
			const searchTerm = this.value.toLowerCase();
			const rows = document.querySelectorAll('tbody tr');

			rows.forEach(row => {
				const studentName = row.querySelector('td:nth-child(2) div:nth-child(2) div:first-child').textContent.toLowerCase();
				const studentId = row.querySelector('td:nth-child(2) div:nth-child(2) div:last-child').textContent.toLowerCase();

				if (studentName.includes(searchTerm) || studentId.includes(searchTerm)) {
					row.style.display = '';
				} else {
					row.style.display = 'none';
				}
			});
		}
	});

	document.getElementById('payment-type').addEventListener('change', function () {
		const jenisPembayaran = this.value;
		const bulanField = document.getElementById('bulan-field');
		const buktiField = document.getElementById('bukti-field');

		if (jenisPembayaran === 'SPP') {
			bulanField.classList.remove('hidden');
		} else {
			bulanField.classList.add('hidden');
		}

		if (jenisPembayaran === 'Pendaftaran') {
			buktiField.classList.add('hidden');
		} else {
			buktiField.classList.remove('hidden');
		}
	});

	document.getElementById('santri-select').addEventListener('change', function () {
		const santriId = this.value;
		const paymentTypeSelect = document.getElementById('payment-type');
		const jumlahInput = document.getElementById('jumlah');
		const jumlahDisplay = document.getElementById('jumlah_display');

		if (!santriId) return;

		fetch(`<?= base_url('pembayaran/get_program_by_santri/') ?>${santriId}`)
			.then(response => response.json())
			.then(data => {
				if (data) {
					paymentTypeSelect.innerHTML = `
				    <option value="">Pilih Jenis Pembayaran</option>
				    <option value="Pendaftaran" data-nominal="${data.biaya_pendaftaran}">
					   Pendaftaran (Rp ${formatRupiah(data.biaya_pendaftaran)})
				    </option>
				    <option value="Daftar Ulang" data-nominal="${data.biaya_daftar_ulang}">
					   Daftar Ulang (Rp ${formatRupiah(data.biaya_daftar_ulang)})
				    </option>
				    <option value="SPP" data-nominal="${data.spp_bulanan}">
					   SPP (Rp ${formatRupiah(data.spp_bulanan)})
				    </option>
				`;

					jumlahInput.value = '';
					jumlahDisplay.value = 'Rp 0';
				}
			});
	});

	document.getElementById('payment-type').addEventListener('change', function () {
		const selectedOption = this.options[this.selectedIndex];
		const nominal = selectedOption.getAttribute('data-nominal') || 0;
		const jumlahInput = document.getElementById('jumlah');
		const jumlahDisplay = document.getElementById('jumlah_display');

		jumlahInput.value = nominal;
		jumlahDisplay.value = 'Rp ' + formatRupiah(nominal);
	});

	function formatRupiah(angka) {
		return parseInt(angka).toLocaleString('id-ID');
	}

	document.addEventListener("DOMContentLoaded", function () {
		document.querySelectorAll(".open-edit-modal").forEach(function (button) {
			button.addEventListener("click", function () {
				const modal = document.getElementById("payment-modal");

				modal.querySelector('form').action = '<?= base_url("pembayaran/update") ?>';
				modal.querySelector('#modal-title').innerHTML = `
			 <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600 inline mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
			 </svg>
			 Edit Pembayaran`;

				modal.querySelector('[name="tahun_ajaran"]').value = button.dataset.tahun;
				if (modal.querySelector('[name="semester"]'))
					modal.querySelector('[name="semester"]').value = button.dataset.semester;
				if (modal.querySelector('[name="bulan"]'))
					modal.querySelector('[name="bulan"]').value = button.dataset.bulan;
				modal.querySelector('[name="jenis_pembayaran"]').value = button.dataset.jenis;
				modal.querySelector('[name="santri_id"]').value = button.dataset.santri;
				modal.querySelector('[name="metode_pembayaran"]').value = button.dataset.metode;
				modal.querySelector('[name="tanggal_pembayaran"]').value = button.dataset.tanggal;
				modal.querySelector('[name="jumlah"]').value = button.dataset.jumlah;
				modal.querySelector('#jumlah_display').value = new Intl.NumberFormat('id-ID', {
					style: 'currency',
					currency: 'IDR'
				}).format(button.dataset.jumlah);
				modal.querySelector('[name="status"]').value = button.dataset.status;

				if (!modal.querySelector('[name="id"]')) {
					const hiddenInput = document.createElement('input');
					hiddenInput.type = 'hidden';
					hiddenInput.name = 'id';
					modal.querySelector('form').appendChild(hiddenInput);
				}
				modal.querySelector('[name="id"]').value = button.dataset.id;

				modal.classList.remove("hidden");
			});
		});
	});
</script>