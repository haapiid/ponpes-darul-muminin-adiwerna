<div class="flex items-center justify-between h-16 px-4 bg-white border-b border-gray-200 top-0 inset-x-0 fixed z-50">
	<button class="md:hidden text-gray-500 focus:outline-none">
		<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
		</svg>
	</button>

	<?php $notif = get_notifications(); ?>
	<?php $notif_count = count($notif); ?>

	<div class="flex items-center space-x-4 justify-end w-full">
		<?php if ($this->session->userdata('user')['role'] == 'admin'): ?>
			<div class="relative">
				<button type="button" id="notifBtn"
					class="relative p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-primary">
					<span class="sr-only">View notifications</span>
					<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
						stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
							d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
					</svg>

					<?php if ($notif_count > 0): ?>
						<span
							class="absolute -top-1 -right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white bg-red-600 rounded-full">
							<?= $notif_count ?>
						</span>
					<?php endif; ?>
				</button>

				<!-- Dropdown Notifikasi -->
				<div id="notifDropdown"
					class="hidden absolute right-0 z-50 mt-2 w-80 max-h-96 overflow-y-auto bg-white border border-gray-200 rounded-xl shadow-lg">
					<div class="p-4 font-semibold border-b">Notifikasi</div>
					<ul class="divide-y divide-gray-100">
						<?php if ($notif_count == 0): ?>
							<li class="p-4 text-sm text-gray-500 text-center">Tidak ada notifikasi</li>
						<?php else: ?>
							<?php foreach ($notif as $n): ?>
								<li class="p-4 text-sm hover:bg-gray-50">
									<a href="<?= site_url('administrator/pembayaran?notif_id=' . $n->id) ?>" class="block">
										<strong class="block text-gray-800"><?= $n->title ?></strong>
										<p class="text-gray-600"><?= $n->message ?></p>
										<small
											class="text-gray-400"><?= date('d M Y H:i', strtotime($n->created_at)) ?></small>
									</a>
								</li>
							<?php endforeach; ?>
						<?php endif; ?>
					</ul>
				</div>
			</div>
		<?php endif; ?>

		<div class="relative ml-3">
			<?php
			$user = $this->session->userdata('user');
			$foto_profil = isset($user['foto_profil']) && $user['foto_profil']
				? base_url('uploads/profiles/' . $user['foto_profil'])
				: 'https://ui-avatars.com/api/?name=' . urlencode($user['nama'] ?? 'Guest') . '&background=random';
			?>
			<div>
				<button type="button"
					class="flex items-center max-w-xs text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-primary"
					id="user-menu">
					<span class="sr-only">Open user menu</span>
					<img class="h-8 w-8 rounded-full" src="<?= $foto_profil; ?>"
						alt="<?= $user['nama'] ?? 'User'; ?>">
				</button>
			</div>
		</div>
	</div>
</div>