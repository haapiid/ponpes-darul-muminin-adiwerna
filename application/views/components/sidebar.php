<?php
$uri1 = $this->uri->segment(1);
$uri2 = $this->uri->segment(2);
$user = $this->session->userdata('user');
$user_role = strtolower(str_replace(' ', '_', $user['role']));
?>

<aside class="hidden md:flex md:flex-shrink-0 fixed inset-y-0 left-0 z-50">
	<div class="flex flex-col w-64 bg-[#f5f5f0] border-r border-[#d0b8a8]">
		<!-- Header -->
		<div class="flex items-center justify-center h-16 px-4 bg-primary">
			<div class="flex items-center space-x-2">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
				</svg>
				<span class="text-xl font-bold text-white">Darul Mu'min</span>
			</div>
		</div>

		<!-- Profile Section -->
		<div class="flex items-center p-4 border-b border-[#d0b8a8] bg-[#e8e8e0]">
			<div class="relative">
				<img class="h-10 w-10 rounded-full object-cover"
					src="<?= isset($user['foto_profil']) && $user['foto_profil'] ? base_url('uploads/profile/' . $user['foto_profil']) : 'https://ui-avatars.com/api/?name=' . urlencode($user['nama'] ?? 'Guest') . '&background=random' ?>"
					alt="Foto Profil">
				<span
					class="absolute bottom-0 right-0 h-3 w-3 rounded-full bg-green-500 border-2 border-white"></span>
			</div>
			<div class="ml-3">
				<p class="text-sm font-medium text-[#5f7161]"><?= isset($user['nama']) ? $user['nama'] : 'Guest' ?>
				</p>
				<p class="text-xs text-[#7d9d9c]"><?= isset($user['role']) ? $user['role'] : '-' ?></p>
			</div>
		</div>

		<!-- Navigation -->
		<div class="flex-1 overflow-y-auto bg-[#f5f5f0]">
			<nav class="px-2 py-4 space-y-1">
				<?php if (in_array($user['role'], ['Administrator', 'Pengajar'])): ?>
					<a href="<?= base_url($user_role) ?>"
						class="flex items-center px-2 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74] <?= $uri1 == $user_role && $uri2 == '' ? 'bg-[#e8e8e0] text-[#6d8b74]' : '' ?>">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
							stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
								d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
						</svg>
						<span class="ml-3">Dashboard</span>
					</a>
				<?php endif; ?>

				<?php if ($user['role'] == 'Administrator'): ?>
					<a href="<?= base_url('administrator/pendaftaran') ?>"
						class="flex items-center px-2 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74] <?= $uri2 == 'pendaftaran' ? 'bg-[#e8e8e0] text-[#6d8b74]' : '' ?>">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
							stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
								d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2" />
						</svg>
						<span class="ml-3">Pendaftaran</span>
					</a>
					<a href="<?= base_url('administrator/program') ?>"
						class="flex items-center px-2 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74] <?= $uri2 == 'program' ? 'bg-[#e8e8e0] text-[#6d8b74]' : '' ?>">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
							stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
								d="M9 5h6M9 9h6m-6 4h6m-6 4h6M4 6h.01M4 10h.01M4 14h.01M4 18h.01" />
						</svg>
						<span class="ml-3">Program</span>
					</a>
					<a href="<?= base_url('administrator/asrama') ?>"
						class="flex items-center px-2 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74] <?= $uri2 == 'asrama' ? 'bg-[#e8e8e0] text-[#6d8b74]' : '' ?>">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
							stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
								d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
						</svg>
						<span class="ml-3">Asrama</span>
					</a>
					<a href="<?= base_url('administrator/user') ?>"
						class="flex items-center px-2 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74] <?= $uri2 == 'user' ? 'bg-[#e8e8e0] text-[#6d8b74]' : '' ?>">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
							stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
								d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
						</svg>
						<span class="ml-3">User</span>
					</a>
				<?php endif; ?>

				<?php if (in_array($user['role'], ['Administrator', 'Pengajar', 'Wali Santri'])): ?>
					<a href="<?= base_url($user_role . '/santri') ?>"
						class="flex items-center px-2 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74] <?= $uri2 == 'santri' ? 'bg-[#e8e8e0] text-[#6d8b74]' : '' ?>">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
							stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
								d="M17 20h5v-2a3 3 0 00-5.356-1.857M7 20H2v-2a3 3 0 015.356-1.857m5.288 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
						</svg>
						<span class="ml-3">Santri</span>
					</a>
				<?php endif; ?>

				<?php if (in_array($user['role'], ['Administrator', 'Pengajar'])): ?>
					<a href="<?= base_url($user_role . '/akademik') ?>"
						class="flex items-center px-2 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74] <?= $uri2 == 'akademik' ? 'bg-[#e8e8e0] text-[#6d8b74]' : '' ?>">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
							stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
								d="M12 6v13m0-13C10.8 5.5 9.2 5 7.5 5S4.2 5.5 3 6.3v13c1.2-.8 2.8-1.3 4.5-1.3s3.3.5 4.5 1.3" />
						</svg>
						<span class="ml-3">Akademik</span>
					</a>
				<?php endif; ?>

				<?php if (in_array($user['role'], ['Administrator'])): ?>
					<a href="<?= base_url('administrator/pembayaran') ?>"
						class="flex items-center px-2 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74] <?= $uri2 == 'pembayaran' ? 'bg-[#e8e8e0] text-[#6d8b74]' : '' ?>">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
							stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
								d="M12 8c-1.657 0-3 .9-3 2s1.343 2 3 2 3 .9 3 2-1.343 2-3 2m0-8c1.1 0 2.1.4 2.6 1M12 8V7m0 1v8m0 0v1" />
						</svg>
						<span class="ml-3">Pembayaran</span>
					</a>
				<?php endif; ?>

				<?php if ($user['role'] == 'Administrator'): ?>
					<div
						x-data="{ open: <?= in_array($uri2, ['kegiatan', 'informasi', 'pengumuman', 'galeri', 'struktur']) ? 'true' : 'false' ?> }">
						<button @click="open = !open" type="button"
							class="w-full flex items-center px-2 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74]"
							:class="{ 'bg-[#e8e8e0] text-[#6d8b74]': open }">
							<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
								stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
									d="M4 6h16M4 12h16M4 18h7" />
							</svg>
							<span class="ml-3">Informasi Umum</span>
							<svg :class="{ 'rotate-180': open }"
								class="ml-auto h-4 w-4 transition-transform transform"
								xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
								stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
									d="M19 9l-7 7-7-7" />
							</svg>
						</button>
						<div x-show="open" class="mt-1 space-y-1 pl-7">
							<a href="<?= base_url('administrator/kegiatan') ?>"
								class="block px-3 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74] <?= $uri2 == 'kegiatan' ? 'bg-[#e8e8e0] text-[#6d8b74]' : '' ?>">Kegiatan</a>
							<a href="<?= base_url('administrator/informasi') ?>"
								class="block px-3 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74] <?= in_array($uri2, ['agenda', 'pengumuman']) ? 'bg-[#e8e8e0] text-[#6d8b74]' : '' ?>">Agenda
								& Pengumuman</a>
							<a href="<?= base_url('administrator/galeri') ?>"
								class="block px-3 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74] <?= $uri2 == 'galeri' ? 'bg-[#e8e8e0] text-[#6d8b74]' : '' ?>">Galeri</a>
							<a href="<?= base_url('administrator/struktur') ?>"
								class="block px-3 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74] <?= $uri2 == 'struktur' ? 'bg-[#e8e8e0] text-[#6d8b74]' : '' ?>">Struktur
								Organisasi</a>
						</div>
					</div>
				<?php endif; ?>

				<?php if ($user['role'] == 'Wali Santri'): ?>
					<a href="<?= base_url($user_role . '/tagihan_saya') ?>"
						class="flex items-center px-2 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74] <?= $uri2 == 'tagihan_saya' ? 'bg-[#e8e8e0] text-[#6d8b74]' : '' ?>">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
							stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
								d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
						</svg>
						<span class="ml-3">Tagihan Saya</span>
					</a>
				<?php endif; ?>
			</nav>
		</div>

		<!-- Footer -->
		<div class="p-4 border-t border-[#d0b8a8] bg-[#e8e8e0]">
			<a href="<?= base_url('profile') ?>"
				class="flex items-center px-2 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74]">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M5.121 17.804A11.955 11.955 0 0112 15c2.136 0 4.132.56 5.879 1.539M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
				</svg>
				<span class="ml-3">Kelola Profil</span>
			</a>
			<a href="<?= base_url('auth/logout') ?>"
				class="flex items-center px-2 py-2 text-sm font-medium rounded-md text-[#5f7161] hover:bg-[#e8e8e0] hover:text-[#6d8b74]">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
				</svg>
				<span class="ml-3">Logout</span>
			</a>
		</div>
	</div>
</aside>