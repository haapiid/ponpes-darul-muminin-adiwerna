<div class="container mx-auto px-4 py-6">
	<!-- Header Section -->
	<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
		<div>
			<h1 class="text-3xl font-bold text-gray-800">Manajemen Pengguna</h1>
			<p class="mt-2 text-gray-600">Kelola data pengguna sistem dengan mudah</p>
		</div>
		<div class="mt-4 md:mt-0">
			<a href="<?= base_url('user/create') ?>"
				class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200 shadow-md">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
					stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
				</svg>
				Tambah Pengguna
			</a>
		</div>
	</div>

	<!-- Stats Cards -->
	<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
		<div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
			<div class="flex items-center">
				<div class="p-3 rounded-full bg-blue-100 text-blue-600">
					<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
						stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
							d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
					</svg>
				</div>
				<div class="ml-4">
					<h3 class="text-sm font-medium text-gray-500">Total Pengguna</h3>
					<p class="text-2xl font-semibold text-gray-800"><?= count($users) ?></p>
				</div>
			</div>
		</div>

		<div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500">
			<div class="flex items-center">
				<div class="p-3 rounded-full bg-purple-100 text-purple-600">
					<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
						stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
							d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
					</svg>
				</div>
				<div class="ml-4">
					<h3 class="text-sm font-medium text-gray-500">Administrator</h3>
					<p class="text-2xl font-semibold text-gray-800">
						<?= count(array_filter($users, function ($user) {
							return $user['role'] === 'Administrator';
						})) ?>
					</p>
				</div>
			</div>
		</div>

		<div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
			<div class="flex items-center">
				<div class="p-3 rounded-full bg-green-100 text-green-600">
					<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
						stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
							d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
					</svg>
				</div>
				<div class="ml-4">
					<h3 class="text-sm font-medium text-gray-500">Wali Santri</h3>
					<p class="text-2xl font-semibold text-gray-800">
						<?= count(array_filter($users, function ($user) {
							return $user['role'] === 'Wali Santri';
						})) ?>
					</p>
				</div>
			</div>
		</div>

		<div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
			<div class="flex items-center">
				<div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
					<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
						stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
							d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
							d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
					</svg>
				</div>
				<div class="ml-4">
					<h3 class="text-sm font-medium text-gray-500">Aktif</h3>
					<p class="text-2xl font-semibold text-gray-800">
						<?= count(array_filter($users, function ($user) {
							return $user['status'] === 'Aktif';
						})) ?>
					</p>
				</div>
			</div>
		</div>
	</div>

	<!-- Search and Filter Section -->
	<form method="get" class="bg-white rounded-xl shadow-md p-6 mb-6">
		<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
			<div class="w-full md:w-64">
				<div class="relative">
					<input type="text" name="keyword" value="<?= $keyword ?>" placeholder="Cari pengguna..."
						class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
					<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none"
							viewBox="0 0 24 24" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
								d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
						</svg>
					</div>
				</div>
			</div>
			<div class="flex items-center gap-3 flex-wrap">
				<select name="role"
					class="w-full md:w-48 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500">
					<option value="">Semua Role</option>
					<?php foreach ($roles as $r): ?>
						<option value="<?= $r ?>" <?= $role_filter == $r ? 'selected' : '' ?>><?= $r ?></option>
					<?php endforeach; ?>
				</select>
				<select name="status"
					class="w-full md:w-48 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500">
					<option value="">Semua Status</option>
					<?php foreach ($status_options as $s): ?>
						<option value="<?= $s ?>" <?= $status_filter == $s ? 'selected' : '' ?>><?= $s ?></option>
					<?php endforeach; ?>
				</select>
				<div class="flex gap-2">
					<button type="submit"
						class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">Filter</button>
					<a href="<?= base_url('administrator/user') ?>"
						class="px-4 py-2 bg-gray-200 text-gray-800 text-sm rounded-lg hover:bg-gray-300">Reset</a>
				</div>
			</div>
		</div>
	</form>

	<!-- Users Table -->
	<div class="bg-white rounded-xl shadow-md overflow-hidden">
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
							Nama
							Pengguna</th>
						<th scope="col"
							class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
							Username</th>
						<th scope="col"
							class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
							Role
						</th>
						<th scope="col"
							class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
							Status</th>
						<th scope="col"
							class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
							Aksi
						</th>
					</tr>
				</thead>
				<tbody class="bg-white divide-y divide-gray-200">
					<?php foreach ($users as $index => $user): ?>
						<tr class="hover:bg-gray-50 transition duration-150">
							<td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
								<?= $index + 1 ?></td>
							<td class="px-6 py-4 whitespace-nowrap">
								<div class="flex items-center">
									<div class="flex-shrink-0 h-10 w-10">
										<img class="h-10 w-10 rounded-full object-cover"
											src="<?= $user['foto_profil'] ? base_url('uploads/profiles/' . $user['foto_profil']) : 'https://ui-avatars.com/api/?name=' . urlencode($user['nama_lengkap']) . '&background=random' ?>"
											alt="">
									</div>
									<div class="ml-4">
										<div class="text-sm font-medium text-gray-900"><?= $user['nama_lengkap'] ?>
										</div>
										<div class="text-sm text-gray-500"><?= $user['email'] ?></div>
									</div>
								</div>
							</td>
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $user['username'] ?>
							</td>
							<td class="px-6 py-4 whitespace-nowrap">
								<?php
								$roleColors = [
									'Administrator' => 'bg-blue-100 text-blue-800',
									'Wali Santri' => 'bg-purple-100 text-purple-800',
									'Pengajar' => 'bg-green-100 text-green-800',
									'Pimpinan' => 'bg-yellow-100 text-yellow-800'
								];
								$color = $roleColors[$user['role']] ?? 'bg-gray-100 text-gray-800';
								?>
								<span
									class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $color ?>">
									<?= $user['role'] ?>
								</span>
							</td>
							<td class="px-6 py-4 whitespace-nowrap">
								<span
									class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $user['status'] === 'Aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
									<?= $user['status'] ?>
								</span>
							</td>
							<td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
								<div class="flex justify-end space-x-2">
									<a href="<?= base_url('user/detail/' . $user['id']) ?>"
										class="text-blue-600 hover:text-blue-900" title="Detail">
										<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
											viewBox="0 0 24 24" stroke="currentColor">
											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
												d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
												d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
										</svg>
									</a>
									<a href="<?= base_url('user/edit/' . $user['id']) ?>"
										class="text-yellow-600 hover:text-yellow-900" title="Edit">
										<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
											viewBox="0 0 24 24" stroke="currentColor">
											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
												d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
										</svg>
									</a>
									<a href="<?= base_url('user/delete/' . $user['id']) ?>"
										class="text-red-600 hover:text-red-900" title="Hapus"
										onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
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
				</tbody>
			</table>
		</div>
		<div class="flex items-center justify-end p-6">
			<?= $pagination ?>
		</div>
	</div>
</div>