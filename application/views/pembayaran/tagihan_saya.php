<?php $user_role = strtolower(str_replace(' ', '_', $this->session->userdata('user')['role'])) ?>
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
	<div>
		<h1 class="text-3xl font-bold text-gray-900">Tagihan Santri Saya</h1>
		<p class="mt-2 text-sm text-gray-600">Cari santri berdasarkan NIS, tanggal lahir, dan nama ibu kandung</p>
	</div>
</div>

<?php if ($this->session->flashdata('success')): ?>
	<div class="bg-green-50 border-l-4 border-green-400 p-4 mb-4">
		<div class="flex">
			<div class="flex-shrink-0">
				<svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
					fill="currentColor">
					<path fill-rule="evenodd"
						d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
						clip-rule="evenodd" />
				</svg>
			</div>
			<div class="ml-3">
				<p class="text-sm text-green-700">
					<?= $this->session->flashdata('success') ?>
				</p>
			</div>
		</div>
	</div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
	<div class="bg-red-50 border-l-4 border-red-400 p-4 mb-4">
		<div class="flex">
			<div class="flex-shrink-0">
				<svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
					fill="currentColor">
					<path fill-rule="evenodd"
						d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
						clip-rule="evenodd" />
				</svg>
			</div>
			<div class="ml-3">
				<p class="text-sm text-red-700">
					<?= $this->session->flashdata('error') ?>
				</p>
			</div>
		</div>
	</div>
<?php endif; ?>

<form action="<?= base_url($user_role . '/tagihan_saya') ?>" method="get"
	class="mb-6 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
	<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
		<input type="text" name="nis" placeholder="NIS Santri" class="border rounded-lg p-2 w-full"
			value="<?= set_value('nis', $this->input->get('nis')) ?>" required>
		<input type="date" name="tanggal_lahir" placeholder="Tanggal Lahir" class="border rounded-lg p-2 w-full"
			value="<?= set_value('tanggal_lahir', $this->input->get('tanggal_lahir')) ?>" required>
		<input type="text" name="nama_ibu" placeholder="Nama Ibu Kandung" class="border rounded-lg p-2 w-full"
			value="<?= set_value('nama_ibu', $this->input->get('nama_ibu')) ?>" required>
	</div>
	<div class="mt-4 text-right">
		<button type="submit" class="bg-blue-600 text-white rounded-lg px-4 py-2 hover:bg-blue-700 transition">Cari
			Tagihan</button>
	</div>
</form>

<?php if (!empty($message)): ?>
	<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
		<div class="text-center py-4">
			<svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none"
				viewBox="0 0 24 24" stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
			</svg>
			<h3 class="mt-2 text-lg font-medium text-gray-900"><?= $message ?></h3>
			<p class="mt-1 text-sm text-gray-500">Silakan periksa kembali data santri yang Anda masukkan.</p>
		</div>
	</div>
<?php elseif (!empty($payments)): ?>
	<!-- Tabel Tagihan -->
	<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
		<div class="flex flex-col md:flex-row md:items-center md:justify-between px-6 py-4 border-b border-gray-200">
			<div class="mb-4 md:mb-0">
				<h3 class="text-lg font-medium text-gray-900">Daftar Tagihan</h3>
				<p class="text-sm text-gray-500">Total <?= count($payments) ?> tagihan ditemukan</p>
			</div>
		</div>

		<div class="overflow-x-auto">
			<table class="min-w-full divide-y divide-gray-200">
				<thead class="bg-gray-50">
					<tr>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.
						</th>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
							Santri
						</th>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
							Jenis
							Pembayaran</th>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
							Jumlah
						</th>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
							Status
						</th>
						<th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
							Aksi
						</th>
					</tr>
				</thead>
				<tbody class="bg-white divide-y divide-gray-200">
					<?php foreach ($payments as $index => $payment): ?>
						<tr class="hover:bg-gray-50 transition-colors duration-150">
							<td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= $index + 1 ?>
							</td>
							<td class="px-6 py-4 whitespace-nowrap">
								<div class="flex items-center">
									<div
										class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
										<span
											class="text-blue-600 font-medium"><?= substr($payment['nama_santri'], 0, 1) ?></span>
									</div>
									<div class="ml-4">
										<div class="text-sm font-medium text-gray-900"><?= $payment['nama_santri'] ?>
										</div>
										<div class="text-sm text-gray-500"><?= $payment['identitas_santri'] ?></div>
									</div>
								</div>
							</td>
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
								<?= $payment['jenis_pembayaran'] ?>
							</td>
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp
								<?= number_format($payment['jumlah'], 0, ',', '.') ?>
							</td>
							<td class="px-6 py-4 whitespace-nowrap">
								<?php if ($payment['status'] == 'Lunas'): ?>
									<span
										class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Lunas</span>
								<?php elseif ($payment['status'] == 'Menunggu Validasi'): ?>
									<span
										class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Menunggu
										Validasi</span>
								<?php elseif ($payment['status'] == 'Ditolak'): ?>
									<span
										class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Ditolak</span>
								<?php else: ?>
									<span
										class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Belum
										Lunas</span>
								<?php endif; ?>
							</td>
							<td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
								<div class="flex justify-end space-x-2">
									<?php if ($payment['status'] == 'Belum Lunas' || $payment['status'] == 'Ditolak'): ?>
										<a href="<?= base_url($user_role . '/tagihan_saya/bayar/' . $payment['id']) ?>"
											class="text-blue-600 hover:text-blue-900 p-1 rounded-full hover:bg-blue-50 transition-colors duration-200"
											title="Bayar Tagihan">
											<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
												viewBox="0 0 24 24" stroke="currentColor">
												<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
													d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
											</svg>
										</a>
									<?php endif; ?>

									<?php if ($payment['status'] == 'Lunas' || $payment['status'] == 'Menunggu Validasi'): ?>
										<a href="<?= base_url('pembayaran/cetak_kwitansi/' . $payment['id']) ?>"
											target="_blank"
											class="text-purple-600 hover:text-purple-900 p-1 rounded-full hover:bg-purple-50 transition-colors duration-200"
											title="Cetak Kwitansi">
											<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
												viewBox="0 0 24 24" stroke="currentColor">
												<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
													d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
											</svg>
										</a>
									<?php endif; ?>

									<?php if ($payment['status'] == 'Menunggu Validasi'): ?>
										<span class="text-gray-400 p-1" title="Pembayaran sedang diproses">
											<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
												viewBox="0 0 24 24" stroke="currentColor">
												<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
													d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
											</svg>
										</span>
									<?php endif; ?>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
<?php endif; ?>