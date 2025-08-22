<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
	<div>
		<h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
		<p class="mt-1 text-sm text-gray-500">Selamat datang kembali, <span
				class="capitalize"><?= $this->session->userdata('user')['role'] ?></span> Pondok Pesantren Darul Mu'min
		</p>
	</div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
	<div class="bg-white rounded-lg shadow-sm p-6">
		<div class="flex items-center">
			<div class="p-3 rounded-full bg-primary/10 text-primary">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
				</svg>
			</div>
			<div class="ml-4">
				<h3 class="text-sm font-medium text-gray-500">Total Santri</h3>
				<p class="text-2xl font-semibold text-gray-900"><?= number_format($total_santri) ?></p>
			</div>
		</div>
	</div>

	<div class="bg-white rounded-lg shadow-sm p-6">
		<div class="flex items-center">
			<div class="p-3 rounded-full bg-accent/10 text-accent">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
				</svg>
			</div>
			<div class="ml-4">
				<h3 class="text-sm font-medium text-gray-500">Pembayaran Bulan Ini</h3>
				<p class="text-2xl font-semibold text-gray-900">Rp
					<?= number_format($total_pembayaran_bulan_ini, 0, ',', '.') ?>
				</p>
				<p class="text-xs text-green-500 mt-1">+<?= round($kenaikan_persen, 1) ?>% dari bulan lalu</p>
			</div>
		</div>
	</div>

	<div class="bg-white rounded-lg shadow-sm p-6">
		<div class="flex items-center">
			<div class="p-3 rounded-full bg-secondary/10 text-secondary">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
				</svg>
			</div>
			<div class="ml-4">
				<h3 class="text-sm font-medium text-gray-500">Pendaftaran Baru</h3>
				<p class="text-2xl font-semibold text-gray-900"><?= number_format($pendaftaran_baru) ?></p>
			</div>
		</div>
	</div>

	<div class="bg-white rounded-lg shadow-sm p-6">
		<div class="flex items-center">
			<div class="p-3 rounded-full bg-blue-100 text-blue-500">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
				</svg>
			</div>
			<div class="ml-4">
				<h3 class="text-sm font-medium text-gray-500">Kapasitas Asrama</h3>
				<p class="text-2xl font-semibold text-gray-900"><?= round($kapasitas_asrama) ?>%</p>
			</div>
		</div>
	</div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
	<div class="bg-white rounded-lg shadow-sm p-6">
		<h3 class="text-lg font-medium text-gray-900 mb-4">Statistik Pendaftaran</h3>
		<canvas id="chartPendaftaran" class="h-64"></canvas>
	</div>

	<div class="bg-white rounded-lg shadow-sm p-6">
		<h3 class="text-lg font-medium text-gray-900 mb-4">Statistik Pembayaran</h3>
		<canvas id="chartPembayaran" class="h-64"></canvas>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
	document.addEventListener('DOMContentLoaded', () => {
		const bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

		fetch('<?= base_url('dashboard/grafik_pendaftaran') ?>')
			.then(res => res.json())
			.then(data => {
				new Chart(document.getElementById('chartPendaftaran').getContext('2d'), {
					type: 'line',
					data: {
						labels: bulanLabels,
						datasets: [{
							label: 'Pendaftaran',
							data: data,
							borderColor: '#0d8f81',
							backgroundColor: 'rgba(13, 143, 129, 0.2)',
							fill: true,
							tension: 0.3
						}]
					}
				});
			});

		fetch('<?= base_url('dashboard/grafik_pembayaran') ?>')
			.then(res => res.json())
			.then(data => {
				new Chart(document.getElementById('chartPembayaran').getContext('2d'), {
					type: 'bar',
					data: {
						labels: bulanLabels,
						datasets: [{
							label: 'Pembayaran (Rp)',
							data: data,
							backgroundColor: 'rgba(110, 197, 116, 0.6)'
						}]
					}
				});
			});
	});
</script>