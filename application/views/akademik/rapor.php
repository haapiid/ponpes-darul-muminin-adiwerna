<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
	<div>
		<h1 class="text-2xl font-bold text-gray-900">Rapor Hafalan</h1>
		<p class="mt-1 text-sm text-gray-500">Evaluasi perkembangan hafalan santri</p>
	</div>
</div>

<?php
$user = $this->session->userdata('user');
$role = isset($user['role']) ? $user['role'] : null;
?>

<div class="border-b border-gray-200 mb-6">
	<nav id="tabNavigation" class="-mb-px flex space-x-8 overflow-x-auto">
		<?php if ($role === 'Administrator' || $role === 'Pengajar'): ?>
			<a href="<?= base_url('akademik') ?>"
				class="<?= uri_string() == 'akademik' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
				Dashboard
			</a>
		<?php endif; ?>

		<?php if ($role === 'Pengajar'): ?>
			<a href="<?= base_url('akademik/setoran') ?>"
				class="<?= uri_string() == 'akademik/setoran' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
				Setoran Hafalan
			</a>
		<?php endif; ?>

		<a href="<?= base_url('akademik/progress') ?>"
			class="<?= uri_string() == 'akademik/progress' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
			Progress Santri
		</a>

		<a href="<?= base_url('akademik/rapor') ?>"
			class="<?= uri_string() == 'akademik/rapor' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
			Rapor Hafalan
		</a>
	</nav>
</div>

<div class="card hover:shadow-lg transition-shadow duration-300">
	<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
		<h3 class="text-lg font-medium text-gray-900">Rapor Hafalan</h3>
		<form method="get" action="<?= base_url('akademik/rapor') ?>"
			class="mt-2 md:mt-0 flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-3">
			<select name="santri_id"
				class="block w-full md:w-48 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
				<option value="">Pilih Santri</option>
				<?php foreach ($santri_list as $s): ?>
					<option value="<?= $s['id'] ?>" <?= isset($santri) && $santri['id'] == $s['id'] ? 'selected' : '' ?>>
						<?= $s['nama'] ?> (NIS: <?= $s['nis'] ?>)
					</option>
				<?php endforeach; ?>
			</select>

			<select name="tahun_ajaran"
				class="block w-full md:w-48 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
				<option value="">Pilih Tahun Ajaran</option>
				<?php foreach ($tahun_ajaran_options as $tahun): ?>
					<option value="<?= $tahun ?>" <?= $this->input->get('tahun_ajaran') == $tahun ? 'selected' : '' ?>>
						<?= $tahun ?>
					</option>
				<?php endforeach; ?>
			</select>

			<select name="semester"
				class="block w-full md:w-48 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
				<?php foreach ($semester_list as $sem): ?>
					<option value="<?= $sem['id'] ?>" <?= $this->input->get('semester') == $sem['id'] ? 'selected' : '' ?>>
						<?= $sem['nama'] ?>
					</option>
				<?php endforeach; ?>
			</select>

			<button type="submit"
				class="px-4 py-2 bg-primary text-white rounded-md hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
				Tampilkan
			</button>
		</form>
	</div>

	<?php if (isset($santri)): ?>
		<div class="bg-gray-50 rounded-lg p-4 mb-6">
			<div class="flex items-center">
				<img class="h-12 w-12 rounded-full object-cover"
					src="<?= $santri['foto'] ? base_url('uploads/santri/' . $santri['foto']) : 'https://randomuser.me/api/portraits/men/1.jpg' ?>"
					alt="Foto Santri">
				<div class="ml-4">
					<h4 class="text-lg font-medium text-gray-900"><?= $santri['nama'] ?></h4>
					<p class="text-sm text-gray-500">
						NIS: <?= $santri['nis'] ?> |
						Kelas: <?= $santri['kelas'] ?> |
						<?= isset($semester_display) ? $semester_display : '' ?>
					</p>
				</div>
			</div>
		</div>

		<div class="overflow-x-auto">
			<table class="min-w-full divide-y divide-gray-200">
				<thead class="bg-gray-50">
					<tr>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Juz</th>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Surat
						</th>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ayat</th>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal
						</th>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai
						</th>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catatan
						</th>
					</tr>
				</thead>
				<tbody class="bg-white divide-y divide-gray-200">
					<?php if (!empty($hafalan)): ?>
						<?php foreach ($hafalan as $item): ?>
							<tr>
								<td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= $item['juz'] ?></td>
								<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $item['surat'] ?></td>
								<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $item['ayat'] ?></td>
								<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
									<?= date('d M Y', strtotime($item['tanggal_setoran'])) ?>
								</td>
								<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
									<?= $item['nilai'] ?>
								</td>
								<td class="px-6 py-4 text-sm text-gray-500">
									<?= !empty($item['catatan']) ? $item['catatan'] : '-' ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr>
							<td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
								Tidak ada data hafalan untuk semester ini
							</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<div class="mt-6 flex justify-end">
			<a href="<?= base_url('akademik/cetak_rapor_pdf?santri_id=' . $santri['id'] . '&tahun_ajaran=' . $this->input->get('tahun_ajaran') . '&semester=' . $this->input->get('semester')) ?>"
				target="_blank"
				class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
				<svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
				</svg>
				Cetak PDF Rapor
			</a>
		</div>
	<?php else: ?>
		<div class="text-center py-12">
			<svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24"
				stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
			</svg>
			<h3 class="mt-2 text-sm font-medium text-gray-900">Pilih santri dan semester</h3>
			<p class="mt-1 text-sm text-gray-500">Silakan pilih santri, tahun ajaran dan semester dari dropdown di atas</p>
		</div>
	<?php endif; ?>
</div>