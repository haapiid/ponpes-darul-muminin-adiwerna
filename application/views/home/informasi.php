<section class="bg-gradient-to-b from-blue-50 to-white py-16">
	<div class="container px-4 mx-auto">
		<!-- Breadcrumb -->
		<nav class="flex mb-8" aria-label="Breadcrumb">
			<ol class="inline-flex items-center space-x-1 md:space-x-2">
				<li class="inline-flex items-center">
					<a href="<?= base_url(); ?>"
						class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-primary">
						<i class="fas fa-home mr-2"></i> Home
					</a>
				</li>
				<li>
					<div class="flex items-center">
						<i class="fas fa-chevron-right text-gray-400 mx-2"></i>
						<a href="<?= base_url('informasi'); ?>"
							class="ml-1 text-sm font-medium text-gray-600 hover:text-primary md:ml-2">Informasi</a>
					</div>
				</li>
				<li aria-current="page">
					<div class="flex items-center">
						<i class="fas fa-chevron-right text-gray-400 mx-2"></i>
						<span class="ml-1 text-sm font-medium text-primary md:ml-2">Jadwal Santri</span>
					</div>
				</li>
			</ol>
		</nav>

		<!-- Header Section -->
		<div class="text-center mb-12">
			<h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
				<i class="fas fa-calendar-alt text-primary mr-2"></i> Jadwal Harian <span class="text-primary">Santri</span>
			</h2>
			<p class="text-lg text-gray-600 max-w-3xl mx-auto">
				Rutinitas harian santri Pondok Pesantren Darul Mu'min untuk membentuk disiplin dan produktivitas
			</p>
		</div>

		<!-- Schedule Navigation -->
		<div class="flex justify-center mb-8">
			<div class="inline-flex rounded-md shadow-sm" role="group">
				<button type="button" class="px-4 py-2 text-sm font-medium rounded-l-lg bg-primary text-white">
					Hari Biasa
				</button>
				<button type="button" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
					Jumat
				</button>
				<button type="button"
					class="px-4 py-2 text-sm font-medium rounded-r-lg text-gray-700 bg-white hover:bg-gray-50">
					Weekend
				</button>
			</div>
		</div>

		<!-- Schedule Table -->
		<div class="bg-white rounded-xl shadow-lg overflow-hidden">
			<div class="overflow-x-auto">
				<table class="w-full">
					<thead class="bg-primary text-white">
						<tr>
							<th class="px-6 py-4 text-left font-semibold">Waktu</th>
							<th class="px-6 py-4 text-left font-semibold">Kegiatan</th>
							<th class="px-6 py-4 text-left font-semibold">Keterangan</th>
						</tr>
					</thead>
					<tbody class="divide-y divide-gray-200">
						<?php
						// Dummy schedule data
						$jadwal = [
							['03:30 - 04:00', 'Bangun Tidur', 'Persiapan shalat tahajud'],
							['04:00 - 04:30', 'Shalat Tahajud', 'Shalat sunnah dan doa'],
							['04:30 - 05:00', 'Shalat Subuh Berjamaah', 'Di masjid pondok'],
							['05:00 - 05:30', 'Tadarus Al-Qur\'an', 'Pembacaan Al-Qur\'an bersama'],
							['05:30 - 06:30', 'Piket Asrama', 'Membersihkan lingkungan asrama'],
							['06:30 - 07:30', 'Sarapan & Persiapan', 'Makan pagi dan persiapan KBM'],
							['07:30 - 12:00', 'Kegiatan Belajar Mengajar', 'Pelajaran formal dan agama'],
							['12:00 - 13:00', 'Shalat Dzuhur & Makan Siang', 'Istirahat dan makan siang'],
							['13:00 - 15:00', 'Kegiatan Belajar Mengajar', 'Lanjutan pelajaran'],
							['15:00 - 15:30', 'Shalat Ashar Berjamaah', 'Di masjid pondok'],
							['15:30 - 17:30', 'Ekstrakurikuler', 'Kegiatan pengembangan diri'],
							['17:30 - 18:30', 'Mandi & Makan Malam', 'Persiapan shalat maghrib'],
							['18:30 - 19:00', 'Shalat Maghrib Berjamaah', 'Di masjid pondok'],
							['19:00 - 20:00', 'Hafalan & Muroja\'ah', 'Menghafal dan mengulang pelajaran'],
							['20:00 - 20:30', 'Shalat Isya\' Berjamaah', 'Di masjid pondok'],
							['20:30 - 21:30', 'Belajar Malam', 'Penyelesaian tugas dan persiapan'],
							['21:30 - 03:30', 'Istirahat Malam', 'Tidur dan istirahat']
						];

						foreach ($jadwal as $i => $item):
							$rowClass = $i % 2 === 0 ? 'bg-white' : 'bg-gray-50';
							?>
							<tr class="<?= $rowClass ?> hover:bg-blue-50 transition-colors">
								<td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
									<div class="flex items-center">
										<i class="far fa-clock text-primary mr-2"></i>
										<?= $item[0] ?>
									</div>
								</td>
								<td class="px-6 py-4 whitespace-nowrap text-gray-600">
									<?= $item[1] ?>
								</td>
								<td class="px-6 py-4 text-gray-600">
									<?= $item[2] ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>

		<!-- Additional Info -->
		<div class="grid md:grid-cols-2 gap-8 mt-12">
			<!-- Important Notes -->
			<div class="bg-white rounded-xl shadow-lg overflow-hidden">
				<div class="bg-primary p-6 text-gray-700">
					<h3 class="text-xl font-bold flex items-center">
						<i class="fas fa-exclamation-circle mr-2"></i> Catatan Penting
					</h3>
				</div>
				<div class="p-6">
					<ul class="space-y-3">
						<li class="flex items-start">
							<div class="bg-primary/10 text-primary p-1 rounded-full mr-3 mt-1">
								<i class="fas fa-circle text-xs"></i>
							</div>
							<span class="text-gray-600">Jadwal bisa berubah sesuai kebijakan pondok</span>
						</li>
						<li class="flex items-start">
							<div class="bg-primary/10 text-primary p-1 rounded-full mr-3 mt-1">
								<i class="fas fa-circle text-xs"></i>
							</div>
							<span class="text-gray-600">Kegiatan khusus akan diumumkan sebelumnya</span>
						</li>
						<li class="flex items-start">
							<div class="bg-primary/10 text-primary p-1 rounded-full mr-3 mt-1">
								<i class="fas fa-circle text-xs"></i>
							</div>
							<span class="text-gray-600">Disiplin waktu adalah kunci keberhasilan</span>
						</li>
					</ul>
				</div>
			</div>

			<!-- Daily Routine Benefits -->
			<div class="bg-white rounded-xl shadow-lg overflow-hidden" data-aos-delay="100">
				<div class="bg-primary p-6 text-gray-700">
					<h3 class="text-xl font-bold flex items-center">
						<i class="fas fa-lightbulb mr-2"></i> Manfaat Rutinitas Harian
					</h3>
				</div>
				<div class="p-6">
					<div class="grid grid-cols-2 gap-4">
						<div class="flex items-start">
							<div class="bg-primary/10 text-primary p-2 rounded-full mr-3">
								<i class="fas fa-brain"></i>
							</div>
							<span class="text-gray-600 text-sm">Disiplin Waktu</span>
						</div>
						<div class="flex items-start">
							<div class="bg-primary/10 text-primary p-2 rounded-full mr-3">
								<i class="fas fa-heart"></i>
							</div>
							<span class="text-gray-600 text-sm">Keseimbangan Hidup</span>
						</div>
						<div class="flex items-start">
							<div class="bg-primary/10 text-primary p-2 rounded-full mr-3">
								<i class="fas fa-book-quran"></i>
							</div>
							<span class="text-gray-600 text-sm">Peningkatan Ibadah</span>
						</div>
						<div class="flex items-start">
							<div class="bg-primary/10 text-primary p-2 rounded-full mr-3">
								<i class="fas fa-users"></i>
							</div>
							<span class="text-gray-600 text-sm">Kebersamaan</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>