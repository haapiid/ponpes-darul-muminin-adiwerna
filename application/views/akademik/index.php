<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
	<div>
		<h1 class="text-2xl font-bold text-gray-900">Manajemen Akademik</h1>
		<p class="mt-1 text-sm text-gray-500">Progres santri, setoran hafalan</p>
	</div>
</div>

<?php
$user = $this->session->userdata('user');
$role = isset($user['role']) ? $user['role'] : null;
?>

<div class="border-b border-gray-200 mb-6">
	<nav id="tabNavigation" class="-mb-px flex space-x-8 overflow-x-auto">

		<?php if ($role === 'Administrator' || $role === 'Pengajar'): ?>
			<a href="<?= base_url('akademik') ?>" class="border-primary text-primary whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
				Dashboard
			</a>
		<?php endif; ?>

		<?php if ($role === 'Pengajar'): ?>
			<a href="<?= base_url('akademik/setoran') ?>" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
				Setoran Hafalan
			</a>
		<?php endif; ?>

		<a href="<?= base_url('akademik/progress') ?>" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
			Progress Santri
		</a>

		<a href="<?= base_url('akademik/rapor') ?>" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
			Rapor Hafalan
		</a>

	</nav>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
	<div class="card hover:shadow-lg transition-shadow duration-300">
		<div class="flex items-center">
			<div class="p-3 rounded-full bg-primary/10 text-primary">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
				</svg>
			</div>
			<div class="ml-4">
				<h3 class="text-sm font-medium text-gray-500">Total Santri</h3>
				<p class="text-2xl font-semibold text-gray-900"><?= number_format($total_santri) ?></p>
			</div>
		</div>
	</div>

	<div class="card hover:shadow-lg transition-shadow duration-300">
		<div class="flex items-center">
			<div class="p-3 rounded-full bg-accent/10 text-accent">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
				</svg>
			</div>
			<div class="ml-4">
				<h3 class="text-sm font-medium text-gray-500">Tuntas 30 Juz</h3>
				<p class="text-2xl font-semibold text-gray-900"><?= number_format($tuntas_30juz) ?></p>
				<p class="text-xs text-gray-500 mt-1"><?= round(($tuntas_30juz / $total_santri) * 100, 1) ?>% dari total santri</p>
			</div>
		</div>
	</div>

	<div class="card hover:shadow-lg transition-shadow duration-300">
		<div class="flex items-center">
			<div class="p-3 rounded-full bg-secondary/10 text-secondary">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
				</svg>
			</div>
			<div class="ml-4">
				<h3 class="text-sm font-medium text-gray-500">Setoran Hari Ini</h3>
				<p class="text-2xl font-semibold text-gray-900"><?= number_format($setoran_hari_ini) ?></p>
				<p class="text-xs text-gray-500 mt-1"><?= date('d F Y') ?></p>
			</div>
		</div>
	</div>
</div>

<div class="card hover:shadow-lg transition-shadow duration-300">
	<h3 class="text-lg font-medium text-gray-900 mb-4">Aktivitas Terakhir</h3>
	<div class="space-y-4">
		<?php if (empty($aktivitas_terakhir)): ?>
			<div class="text-center py-8 text-gray-500">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
				</svg>
				<p class="mt-2">Belum ada aktivitas terakhir</p>
			</div>
		<?php else: ?>
			<?php foreach ($aktivitas_terakhir as $aktivitas): ?>
				<div class="flex items-start">
					<div class="flex-shrink-0 <?= $aktivitas['jenis_setoran'] == 'Ujian' ? 'bg-green-100 text-green-600' : ($aktivitas['jenis_setoran'] == 'Murojaah' ? 'bg-blue-100 text-blue-600' : 'bg-purple-100 text-purple-600') ?> rounded-full p-2">
						<?php if ($aktivitas['jenis_setoran'] == 'Ujian'): ?>
							<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
							</svg>
						<?php elseif ($aktivitas['jenis_setoran'] == 'Murojaah'): ?>
							<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
							</svg>
						<?php else: ?>
							<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
							</svg>
						<?php endif; ?>
					</div>
					<div class="ml-3 flex-1">
						<div class="flex items-center justify-between">
							<p class="text-sm font-medium text-gray-900"><?= $aktivitas['nama_santri'] ?></p>
							<span class="text-xs text-gray-500"><?= waktu_lalu($aktivitas['tanggal_setoran']) ?></span>
						</div>
						<p class="text-sm text-gray-600">
							<?= $aktivitas['jenis_setoran'] == 'Ujian' ? 'Mengikuti ujian' : ($aktivitas['jenis_setoran'] == 'Murojaah' ? 'Murojaah' : 'Setoran baru') ?>
							Juz <?= $aktivitas['juz'] ?> (<?= $aktivitas['surat'] ?> <?= $aktivitas['ayat'] ? 'Ayat ' . $aktivitas['ayat'] : '' ?>)
						</p>
						<?php if ($aktivitas['nilai']): ?>
							<p class="text-sm <?= $aktivitas['nilai'] == 'A' ? 'text-green-600' : ($aktivitas['nilai'] == 'B' ? 'text-blue-600' : 'text-yellow-600') ?>">
								Nilai: <?= $aktivitas['nilai'] ?>
								(<?= $aktivitas['nilai'] == 'A' ? 'Sangat Baik' : ($aktivitas['nilai'] == 'B' ? 'Baik' : 'Cukup') ?>)
							</p>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
</div>

<div class="card mt-6 hover:shadow-lg transition-shadow duration-300">
	<h3 class="text-lg font-medium text-gray-900 mb-4">Statistik Hafalan Bulan Ini</h3>
	<div class="h-64">
		<canvas id="hafalanChart"></canvas>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
	document.addEventListener('DOMContentLoaded', function() {
		const ctx = document.getElementById('hafalanChart').getContext('2d');

		const dataFromServer = <?= json_encode(array_values($statistik_bulan_ini)) ?>;

		const chart = new Chart(ctx, {
			type: 'bar',
			data: {
				labels: ['Hafalan Baru', 'Murojaah', 'Ujian'],
				datasets: [{
					label: 'Jumlah Setoran',
					data: dataFromServer,
					backgroundColor: [
						'rgba(79, 70, 229, 0.7)',
						'rgba(99, 102, 241, 0.7)',
						'rgba(129, 140, 248, 0.7)'
					],
					borderColor: [
						'rgba(79, 70, 229, 1)',
						'rgba(99, 102, 241, 1)',
						'rgba(129, 140, 248, 1)'
					],
					borderWidth: 1
				}]
			},
			options: {
				responsive: true,
				maintainAspectRatio: false,
				scales: {
					y: {
						beginAtZero: true,
						ticks: {
							stepSize: 1
						}
					}
				},
				plugins: {
					legend: {
						display: false
					}
				}
			}
		});
	});
</script>