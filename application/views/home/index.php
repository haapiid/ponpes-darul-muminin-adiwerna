<section class="relative h-screen flex items-center justify-center overflow-hidden">
	<img src="<?= base_url('assets/ulumul.jpg'); ?>" alt="Gambar muslim berdoa"
		class="absolute w-full h-full object-cover z-0">

	<div class="absolute inset-0 bg-black/50 z-10"></div>

	<div class="container relative z-20 px-6 mx-auto text-center">
		<h1 class="text-5xl md:text-7xl font-bold text-white mb-6" data-aos="fade-up">
			Pondok Pesantren <span class="gradient-text">Darul Mu'min</span>
		</h1>
		<p class="text-xl md:text-2xl text-gray-200 mb-8 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">
			Mencetak generasi Qur'ani yang berakhlak mulia dengan pendekatan pendidikan modern berbasis nilai-nilai
			Islam.
		</p>
		<div class="flex flex-col sm:flex-row justify-center gap-4" data-aos="fade-up" data-aos-delay="200">
			<a href="<?= base_url('login'); ?>"
				class="px-8 py-3 bg-white text-blue-600 font-semibold rounded-full hover:bg-gray-100 transition duration-300 shadow-lg">
				<i class="fas fa-sign-in-alt mr-2"></i> Login
			</a>
			<a href="<?= base_url('register'); ?>"
				class="px-8 py-3 bg-blue-600 text-white font-semibold rounded-full hover:bg-blue-700 transition duration-300 shadow-lg">
				<i class="fas fa-user-plus mr-2"></i> Daftar Sekarang
			</a>
		</div>
	</div>

	<div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 z-20 animate-bounce" data-aos="fade-up"
		data-aos-delay="300">
		<a href="#about" class="text-white">
			<i class="fas fa-chevron-down text-2xl"></i>
		</a>
	</div>
</section>

<section id="about" class="py-20 bg-gradient-to-b from-gray-50 to-white">
	<div class="container mx-auto px-6">
		<div class="flex flex-col lg:flex-row items-center">
			<div class="lg:w-1/2 mb-10 lg:mb-0" data-aos="fade-right">
				<div class="relative">
					<img src="<?= base_url('assets/logo.png'); ?>" alt="Tentang Kami"
						class="rounded-xl shadow-2xl w-full max-w-md mx-auto">
					<div class="absolute -bottom-5 -right-5 bg-blue-500 p-6 rounded-xl shadow-lg hidden md:block">
						<h3 class="text-white font-bold text-xl">Sejak 2024</h3>
						<p class="text-blue-100">Mendidik Generasi</p>
					</div>
				</div>
			</div>

			<div class="lg:w-1/2 lg:pl-12" data-aos="fade-left">
				<h2 class="text-4xl font-bold text-gray-800 mb-6">
					Tentang <span class="gradient-text">Pesantren Kami</span>
				</h2>
				<p class="text-gray-600 mb-4">
					Pondok Pesantren Darul Mu'min adalah lembaga pendidikan Islam swasta di bawah naungan Yayasan Darul
					Mumin Tilaawati, berlokasi di Jl. Seroja Gg. Pemuda Pancasila, Dk. Kesaden, Desa Ujungrusi RT 38 RW
					03, Kecamatan Adiwerna, Kabupaten Tegal, Jawa Tengah.
				</p>
				<p class="text-gray-600 mb-4">
					Didirikan pada 8 Mei 2024 oleh KH. Muhammad Khafid Mu'arif, pesantren ini menggunakan sistem
					pendidikan berasrama dengan pendekatan khas Salafiyah, yang fokus pada pengkajian kitab kuning dan
					pembinaan adab santri secara intensif dan menyeluruh.
				</p>
				<div class="mt-8">
					<a href="<?= base_url('profil'); ?>"
						class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-white bg-gradient-to-r from-blue-500 to-teal-500 hover:from-blue-600 hover:to-teal-600 transition duration-300">
						Selengkapnya
						<i class="fas fa-arrow-right ml-2"></i>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="py-16 bg-gray-900 text-white">
	<div class="container mx-auto px-6">
		<div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
			<div class="p-6 rounded-xl bg-gray-800/50 backdrop-blur-sm" data-aos="fade-up" data-aos-delay="100">
				<div class="text-4xl font-bold mb-2 gradient-text">20+</div>
				<div class="text-gray-300">Pengajar Berpengalaman</div>
			</div>
			<div class="p-6 rounded-xl bg-gray-800/50 backdrop-blur-sm" data-aos="fade-up" data-aos-delay="200">
				<div class="text-4xl font-bold mb-2 gradient-text">10+</div>
				<div class="text-gray-300">Program Unggulan</div>
			</div>
			<div class="p-6 rounded-xl bg-gray-800/50 backdrop-blur-sm" data-aos="fade-up" data-aos-delay="300">
				<div class="text-4xl font-bold mb-2 gradient-text">24/7</div>
				<div class="text-gray-300">Pembinaan Santri</div>
			</div>
		</div>
	</div>
</section>

<section class="py-20 bg-white">
	<div class="container mx-auto px-6">
		<div class="text-center mb-16">
			<h2 class="text-4xl font-bold text-gray-800 mb-4" data-aos="fade-up">
				<span class="gradient-text">Kegiatan</span> Pesantren
			</h2>
			<p class="text-xl text-gray-600 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
				Berbagai aktivitas harian dan rutinitas pendidikan yang membentuk karakter santri.
			</p>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
			<?php foreach ($kegiatan as $item): ?>
				<div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2"
					data-aos="fade-up" <?= isset($item['delay']) ? 'data-aos-delay="' . $item['delay'] . '"' : '' ?>>
					<div class="relative h-48 overflow-hidden">
						<?php if (!empty($item['gambar'])): ?>
							<img src="<?= base_url('uploads/kegiatan/' . $item['gambar']) ?>"
								alt="<?= $item['nama_kegiatan'] ?>"
								class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
						<?php else: ?>
							<img src="<?= base_url('uploads/profile/profile_1.jpg') ?>" alt="<?= $item['nama_kegiatan'] ?>"
								class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
						<?php endif; ?>

						<div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
						<div class="absolute bottom-0 left-0 p-4">
							<?php
							$badge_classes = [
								'rutinitas' => 'bg-blue-100 text-blue-800',
								'pembelajaran' => 'bg-green-100 text-green-800',
								'ekstrakurikuler' => 'bg-yellow-100 text-yellow-800',
								'khusus' => 'bg-purple-100 text-purple-800'
							];
							$badge_class = $badge_classes[$item['jenis_kegiatan']] ?? 'bg-gray-100 text-gray-800';
							?>
							<span class="<?= $badge_class ?> text-xs font-semibold px-2.5 py-0.5 rounded">
								<?= ucfirst($item['jenis_kegiatan']) ?>
							</span>
							<h3 class="text-xl font-bold text-white mt-1"><?= $item['nama_kegiatan'] ?></h3>
						</div>
					</div>
					<div class="p-6">
						<div class="flex items-center text-sm text-gray-500 mb-3">
							<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24"
								stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
									d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
							</svg>
							<?php
							$hari = !empty($item['hari_pelaksanaan']) ? str_replace(',', '-', $item['hari_pelaksanaan']) : 'Setiap Hari';
							$waktu_mulai = date('H:i', strtotime($item['waktu_mulai']));
							$waktu_selesai = date('H:i', strtotime($item['waktu_selesai']));
							echo "$hari, $waktu_mulai - $waktu_selesai WIB";
							?>
						</div>
						<p class="text-gray-600 mb-4">
							<?= character_limiter($item['deskripsi'], 100) ?>
						</p>
						<div class="flex justify-between items-center">
							<span class="text-xs bg-gray-100 px-2 py-1 rounded-full text-gray-500">
								<i class="fas fa-users mr-1"></i> <?= $item['peserta'] ?>
							</span>
							<a href="<?= base_url('detail_kegiatan/' . $item['id']) ?>"
								class="text-blue-500 font-medium hover:text-blue-700 text-sm inline-flex items-center">
								Detail <i class="fas fa-chevron-right ml-1"></i>
							</a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="text-center mt-12">
			<a href="<?= base_url('kegiatan') ?>"
				class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-white bg-gradient-to-r from-blue-500 to-teal-500 hover:from-blue-600 hover:to-teal-600 transition duration-300">
				<i class="fas fa-calendar-alt mr-2"></i> Jadwal Kegiatan Lengkap
			</a>
		</div>
	</div>
</section>

<section class="py-20 bg-gray-50">
	<div class="container mx-auto px-6">
		<div class="text-center mb-16" data-aos="fade-up">
			<h2 class="text-4xl font-bold text-gray-800 mb-4" data-aos="fade-up">
				<span class="gradient-text">Informasi</span> Terbaru
			</h2>
			<p class="text-lg text-gray-600 max-w-2xl mx-auto">Seluruh agenda dan pengumuman terkini dari Pondok
				Pesantren</p>

		</div>

		<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
			<!-- Card Informasi -->
			<?php foreach ($informasi_terbaru as $info): ?>
				<div class="bg-white rounded-xl shadow-md hover:shadow-lg transition duration-300 overflow-hidden"
					data-aos="fade-up">
					<div class="flex flex-col md:flex-row">
						<div
							class="md:w-1/3 bg-<?= $info->jenis == 'agenda' ? 'blue' : 'green' ?>-100 flex items-center justify-center p-6">
							<div class="text-center">
								<div class="text-3xl font-bold text-<?= $info->jenis == 'agenda' ? 'blue' : 'green' ?>-600">
									<?= date('d', strtotime($info->tanggal_mulai)) ?>
								</div>
								<div class="text-sm uppercase text-<?= $info->jenis == 'agenda' ? 'blue' : 'green' ?>-600">
									<?= date('M', strtotime($info->tanggal_mulai)) ?>
								</div>
							</div>
						</div>

						<div class="md:w-2/3 p-6">
							<div class="flex items-center mb-2">
								<span class="px-2 py-1 text-xs font-semibold rounded-full 
									<?= $info->jenis == 'agenda' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' ?>">
									<?= ucfirst($info->jenis) ?>
								</span>
								<span class="ml-2 text-sm text-gray-500">
									<?= date('d M Y', strtotime($info->ditampilkan_mulai)) ?>
								</span>
							</div>

							<h3 class="text-xl font-semibold text-gray-800 mb-2"><?= $info->judul ?></h3>

							<?php if ($info->jenis == 'agenda'): ?>
								<p class="text-gray-600 mb-2">
									<i class="far fa-clock mr-1"></i>
									<?= date('H:i', strtotime($info->tanggal_mulai)) ?>
									- <?= date('H:i', strtotime($info->tanggal_selesai)) ?> WIB
								</p>
							<?php endif; ?>

							<p class="text-gray-500 mb-4 line-clamp-2">
								<?= strip_tags(character_limiter($info->isi, 120)) ?>
							</p>

							<a href="<?= base_url('detail_agenda/' . $info->id) ?>"
								class="text-<?= $info->jenis == 'agenda' ? 'blue' : 'green' ?>-500 hover:text-<?= $info->jenis == 'agenda' ? 'blue' : 'green' ?>-700 font-medium inline-flex items-center">
								<?= $info->jenis == 'agenda' ? 'Detail Agenda' : 'Baca Selengkapnya' ?>
								<i class="fas fa-arrow-right ml-2"></i>
							</a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="text-center mt-12">
			<a href="<?= base_url('pengumuman_agenda') ?>"
				class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition duration-150">
				Lihat Semua Informasi
				<svg class="ml-3 -mr-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
					fill="currentColor">
					<path fill-rule="evenodd"
						d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z"
						clip-rule="evenodd" />
				</svg>
			</a>
		</div>
	</div>
</section>

<section class="py-20 bg-white">
	<div class="container mx-auto px-6">
		<div class="text-center mb-16">
			<h2 class="text-4xl font-bold text-gray-800 mb-4" data-aos="fade-up">
				Galeri <span class="gradient-text">Kegiatan</span>
			</h2>
			<p class="text-xl text-gray-600 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
				Dokumentasi berbagai kegiatan dan momen berharga di Pondok Pesantren Darul Mu'min.
			</p>
		</div>

		<?php if (!empty($latest_gallery)): ?>
			<div class="grid grid-cols-2 md:grid-cols-4 gap-4" data-aos="fade-up">
				<?php foreach ($latest_gallery as $gallery): ?>
					<a href="<?= base_url('galeri/detail/' . $gallery['id']); ?>"
						class="group relative block overflow-hidden rounded-xl shadow-md">
						<img src="<?= base_url('uploads/galeri/' . $gallery['gambar']); ?>" alt="<?= $gallery['judul']; ?>"
							class="w-full h-48 object-cover">
						<div
							class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-4 opacity-0 group-hover:opacity-100 transition duration-300">
							<h3 class="text-white font-medium"><?= $gallery['judul']; ?></h3>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else: ?>
			<div class="text-center py-8">
				<p class="text-gray-500">Belum ada galeri yang tersedia</p>
			</div>
		<?php endif; ?>

		<div class="text-center mt-12">
			<a href="<?= base_url('galeri'); ?>"
				class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-white bg-gradient-to-r from-blue-500 to-teal-500 hover:from-blue-600 hover:to-teal-600 transition duration-300">
				Lihat Galeri Lengkap
			</a>
		</div>
	</div>
</section>

<section class="py-20 bg-gradient-to-r from-blue-600 to-teal-600 text-white">
	<div class="container mx-auto px-6 text-center">
		<h2 class="text-4xl font-bold mb-6" data-aos="fade-up">Siap Bergabung Dengan Kami?</h2>
		<p class="text-xl mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
			Daftarkan putra/putri Anda sekarang dan dapatkan pendidikan terbaik berbasis Al-Qur'an dan Sunnah.
		</p>
		<div class="flex flex-col sm:flex-row justify-center gap-4" data-aos="fade-up" data-aos-delay="200">
			<a href="<?= base_url('alur'); ?>"
				class="px-8 py-3 bg-white text-blue-600 font-semibold rounded-full hover:bg-gray-100 transition duration-300 shadow-lg">
				<i class="fas fa-info-circle mr-2"></i> Info Pendaftaran
			</a>
			<a href="<?= base_url('pendaftaran/formulir'); ?>"
				class="px-8 py-3 bg-transparent border-2 border-white text-white font-semibold rounded-full hover:bg-white/10 transition duration-300 shadow-lg">
				<i class="fas fa-edit mr-2"></i> Daftar Sekarang
			</a>
		</div>
	</div>
</section>

<section class="py-20 bg-white">
	<div class="container mx-auto px-6">
		<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
			<div data-aos="fade-right">
				<h2 class="text-3xl font-bold text-gray-800 mb-6">Hubungi Kami</h2>

				<div class="space-y-6">
					<div class="flex items-start">
						<div class="bg-blue-100 text-blue-600 p-3 rounded-lg mr-4">
							<i class="fas fa-map-marker-alt text-lg"></i>
						</div>
						<div>
							<h3 class="text-lg font-semibold text-gray-800 mb-1">Lokasi</h3>
							<p class="text-gray-600">Jl. Seroja Gg. Pemuda Pancasila, Dk. Kesaden, Desa Ujungrusi RT 38
								RW 03, Kecamatan Adiwerna, Kabupaten Tegal, Jawa Tengah</p>
						</div>
					</div>

					<div class="flex items-start">
						<div class="bg-blue-100 text-blue-600 p-3 rounded-lg mr-4">
							<i class="fas fa-phone-alt text-lg"></i>
						</div>
						<div>
							<h3 class="text-lg font-semibold text-gray-800 mb-1">Telepon/WhatsApp</h3>
							<p class="text-gray-600">0851-8461-6366</p>
						</div>
					</div>

					<div class="flex items-start">
						<div class="bg-blue-100 text-blue-600 p-3 rounded-lg mr-4">
							<i class="fas fa-envelope text-lg"></i>
						</div>
						<div>
							<h3 class="text-lg font-semibold text-gray-800 mb-1">Email</h3>
							<p class="text-gray-600">darulmumin4@gmail.com</p>
						</div>
					</div>

					<div class="flex items-start">
						<div class="bg-blue-100 text-blue-600 p-3 rounded-lg mr-4">
							<i class="fas fa-clock text-lg"></i>
						</div>
						<div>
							<h3 class="text-lg font-semibold text-gray-800 mb-1">Jam Operasional</h3>
							<p class="text-gray-600">Senin - Jum'at: 08:00 - 16:00 WIB</p>
							<p class="text-gray-600">Sabtu: 08:00 - 12:00 WIB</p>
						</div>
					</div>
				</div>
			</div>

			<div class="rounded-xl overflow-hidden shadow-xl" data-aos="fade-left">
				<iframe
					src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d2720.10652509525!2d109.12330311765848!3d-6.935555727720727!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6fb9007e7cba97%3A0xd67f4de681c9a199!2sPON%20PES%20DARUL%20MU'MIN!5e0!3m2!1sid!2sid!4v1747801725220!5m2!1sid!2sid"
					width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
			</div>
		</div>
	</div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
	AOS.init({
		duration: 800,
		easing: 'ease-in-out',
		once: true
	});
</script>