<nav class="bg-white/80 backdrop-blur-md shadow-sm fixed w-full z-50 border-b border-gray-100">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="flex justify-between h-20 items-center">
			<div class="flex-shrink-0 flex items-center">
				<a href="<?= base_url(); ?>" class="flex items-center">
					<img class="h-10 w-auto" src="<?= base_url('assets/logo.png'); ?>" alt="Logo">
					<span class="ml-3 text-xl font-bold gradient-text">Darul Mu'min</span>
				</a>
			</div>

			<div class="hidden md:flex items-center space-x-8">
				<a href="<?= base_url(); ?>"
					class="text-gray-700 hover:text-blue-600 px-3 py-2 font-medium transition-all duration-300 <?= ($this->uri->segment(1) == '') ? 'text-blue-600 font-semibold' : ''; ?>">
					Home
				</a>

				<a href="<?= base_url('profil'); ?>"
					class="text-gray-700 hover:text-blue-600 px-3 py-2 font-medium transition-all duration-300 <?= ($this->uri->segment(1) == 'profil') ? 'text-blue-600 font-semibold' : ''; ?>">
					Profil
				</a>

				<a href="<?= base_url('kegiatan'); ?>"
					class="text-gray-700 hover:text-blue-600 px-3 py-2 font-medium transition-all duration-300 <?= ($this->uri->segment(1) == 'profil') ? 'text-blue-600 font-semibold' : ''; ?>">
					Kegiatan
				</a>

				<div class="relative group">
					<button
						class="text-gray-700 hover:text-blue-600 px-3 py-2 font-medium transition-all duration-300 flex items-center">
						Pendaftaran
						<svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
						</svg>
					</button>
					<div
						class="absolute left-0 mt-2 w-56 origin-top-left rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 -translate-y-2 z-50">
						<div class="py-1">
							<a href="<?= base_url('alur'); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Info
								Pendaftaran</a>
							<a href="<?= base_url('pendaftaran/formulir'); ?>"
								class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Pendaftaran Online</a>
						</div>
					</div>
				</div>

				<a href="<?= base_url('galeri'); ?>"
					class="text-gray-700 hover:text-blue-600 px-3 py-2 font-medium transition-all duration-300 <?= ($this->uri->segment(1) == 'galeri') ? 'text-blue-600 font-semibold' : ''; ?>">
					Galeri
				</a>

				<div class="relative group">
					<button
						class="text-gray-700 hover:text-blue-600 px-3 py-2 font-medium transition-all duration-300 flex items-center">
						Informasi
						<svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
						</svg>
					</button>
					<div
						class="absolute left-0 mt-2 w-56 origin-top-left rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 -translate-y-2 z-50">
						<div class="py-1">
							<a href="<?= base_url('pengumuman_agenda'); ?>"
								class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Pengumuman & Agenda</a>
							<a href="<?= base_url('informasi'); ?>"
								class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Jadwal Santri</a>
						</div>
					</div>
				</div>

				<a href="<?= base_url('kontak'); ?>"
					class="text-gray-700 hover:text-blue-600 px-3 py-2 font-medium transition-all duration-300 <?= ($this->uri->segment(1) == 'kontak') ? 'text-blue-600 font-semibold' : ''; ?>">
					Kontak
				</a>
			</div>

			<div class="md:hidden flex items-center">
				<button type="button"
					class="inline-flex items-center justify-center p-2 rounded-md text-gray-700 hover:text-blue-600 focus:outline-none"
					aria-controls="mobile-menu" aria-expanded="false" id="mobile-menu-button">
					<span class="sr-only">Open main menu</span>
					<svg class="block h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
					</svg>
				</button>
			</div>
		</div>
	</div>

	<div class="md:hidden hidden origin-top" id="mobile-menu">
		<div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-white shadow-lg">
			<a href="<?= base_url(); ?>"
				class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50">Home</a>
			<a href="<?= base_url('profil'); ?>"
				class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50">Profil</a>

			<div class="relative">
				<button
					class="w-full text-left px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 flex justify-between items-center"
					id="program-mobile-toggle">
					Program
					<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
					</svg>
				</button>
				<div class="hidden pl-4 mt-1" id="program-mobile-menu">
					<a href="<?= base_url('program_l'); ?>"
						class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50">Program
						KBM</a>
					<a href="<?= base_url('ekskul'); ?>"
						class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50">Ekstrakurikuler</a>
				</div>
			</div>

			<div class="relative">
				<button
					class="w-full text-left px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 flex justify-between items-center"
					id="pendaftaran-mobile-toggle">
					Pendaftaran
					<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
					</svg>
				</button>
				<div class="hidden pl-4 mt-1" id="pendaftaran-mobile-menu">
					<a href="<?= base_url('alur'); ?>"
						class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50">Info
						Pendaftaran</a>
					<a href="<?= base_url('pendaftaran/formulir'); ?>"
						class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50">Pendaftaran
						Online</a>
				</div>
			</div>

			<a href="<?= base_url('galeri'); ?>"
				class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50">Galeri</a>

			<div class="relative">
				<button
					class="w-full text-left px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 flex justify-between items-center"
					id="informasi-mobile-toggle">
					Informasi
					<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
					</svg>
				</button>
				<div class="hidden pl-4 mt-1" id="informasi-mobile-menu">
					<a href="<?= base_url('pengumuman'); ?>"
						class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50">Pengumuman</a>
					<a href="<?= base_url('agenda'); ?>"
						class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50">Agenda</a>
					<a href="<?= base_url('informasi'); ?>"
						class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50">Jadwal
						Santri</a>
				</div>
			</div>

			<a href="<?= base_url('kontak'); ?>"
				class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50">Kontak</a>
		</div>
	</div>
</nav>

<script>
	document.getElementById('mobile-menu-button').addEventListener('click', function () {
		const menu = document.getElementById('mobile-menu');
		menu.classList.toggle('hidden');
	});

	document.getElementById('program-mobile-toggle').addEventListener('click', function () {
		document.getElementById('program-mobile-menu').classList.toggle('hidden');
	});

	document.getElementById('pendaftaran-mobile-toggle').addEventListener('click', function () {
		document.getElementById('pendaftaran-mobile-menu').classList.toggle('hidden');
	});

	document.getElementById('informasi-mobile-toggle').addEventListener('click', function () {
		document.getElementById('informasi-mobile-menu').classList.toggle('hidden');
	});
</script>