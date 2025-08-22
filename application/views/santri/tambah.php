<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
	<div>
		<h1 class="text-2xl font-bold text-gray-900">Tambah Santri Baru</h1>
		<p class="mt-1 text-sm text-gray-500">Isi formulir berikut untuk menambahkan santri baru</p>
	</div>
	<div class="mt-4 md:mt-0">
		<button onclick="history.back()"
			class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
			<svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none"
				viewBox="0 0 24 24" stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M10 19l-7-7m0 0l7-7m-7 7h18" />
			</svg>
			Kembali
		</button>
	</div>
</div>

<div class="bg-white shadow rounded-lg p-6">
	<?= form_open_multipart('santri/tambah') ?>
	<div class="mb-8">
		<h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Data Pribadi</h3>
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<div>
				<label for="nis" class="block text-sm font-medium text-gray-700 mb-1">NIS</label>
				<input type="text" id="nis" name="nis"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
				<?= form_error('nis', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
			</div>

			<div>
				<label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
				<input type="text" id="nama" name="nama"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
				<?= form_error('nama', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
			</div>

			<div>
				<label for="nik" class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
				<input type="text" id="nik" name="nik"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div>
				<label for="tempat_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tempat
					Lahir</label>
				<input type="text" id="tempat_lahir" name="tempat_lahir"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div>
				<label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal
					Lahir</label>
				<input type="date" id="tanggal_lahir" name="tanggal_lahir"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
				<div class="mt-1 space-y-2">
					<div class="flex items-center">
						<input id="laki" name="jenis_kelamin" type="radio" value="L" checked
							class="h-4 w-4 text-primary focus:ring-primary border-gray-300">
						<label for="laki" class="ml-2 block text-sm text-gray-700">Laki-laki</label>
					</div>
					<div class="flex items-center">
						<input id="perempuan" name="jenis_kelamin" type="radio" value="P"
							class="h-4 w-4 text-primary focus:ring-primary border-gray-300">
						<label for="perempuan" class="ml-2 block text-sm text-gray-700">Perempuan</label>
					</div>
				</div>
			</div>

			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Foto Profil</label>
				<div class="mt-1 flex items-center">
					<span class="inline-block h-12 w-12 rounded-full overflow-hidden bg-gray-100">
						<svg class="h-full w-full text-gray-300" fill="currentColor" viewBox="0 0 24 24">
							<path
								d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
						</svg>
					</span>
					<input type="file" name="foto" id="foto" class="hidden">
					<button type="button" onclick="document.getElementById('foto').click()"
						class="ml-3 bg-white py-1 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
						Pilih Foto
					</button>
				</div>
			</div>
		</div>
	</div>

	<div class="mb-8">
		<h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Data Orang Tua</h3>
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<div>
				<label for="nama_ayah" class="block text-sm font-medium text-gray-700 mb-1">Nama Ayah</label>
				<input type="text" id="nama_ayah" name="nama_ayah"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div>
				<label for="pekerjaan_ayah" class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan
					Ayah</label>
				<input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div>
				<label for="nama_ibu" class="block text-sm font-medium text-gray-700 mb-1">Nama Ibu</label>
				<input type="text" id="nama_ibu" name="nama_ibu"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div>
				<label for="pekerjaan_ibu" class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan
					Ibu</label>
				<input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div class="md:col-span-2">
				<label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
				<textarea id="alamat" name="alamat" rows="3"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"></textarea>
			</div>

			<div>
				<label for="no_hp_orang_tua" class="block text-sm font-medium text-gray-700 mb-1">No. HP Orang
					Tua</label>
				<input type="text" id="no_hp_orang_tua" name="no_hp_orang_tua"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>
		</div>
	</div>

	<div class="mb-8">
		<h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Data Pendidikan</h3>
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<div>
				<label for="program_id" class="block text-sm font-medium text-gray-700 mb-1">Program</label>
				<select id="program_id" name="program_id"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
					<option value="">Pilih Program</option>
					<?php foreach ($programs as $program): ?>
						<option value="<?= $program['id'] ?>"><?= $program['nama'] ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="kelas" class="block text-sm font-medium text-gray-700 mb-1">Kelas/Tingkat</label>
				<input type="text" id="kelas" name="kelas"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"
					placeholder="Contoh: 2 IPA atau Tingkat 3">
			</div>

			<div>
				<label for="pendidikan_terakhir" class="block text-sm font-medium text-gray-700 mb-1">Pendidikan
					Terakhir</label>
				<select id="pendidikan_terakhir" name="pendidikan_terakhir"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
					<option value="">Pilih Pendidikan</option>
					<option value="sd">SD/MI</option>
					<option value="smp">SMP/MTs</option>
					<option value="sma">SMA/MA</option>
				</select>
			</div>

			<div>
				<label for="asal_sekolah" class="block text-sm font-medium text-gray-700 mb-1">Asal
					Sekolah</label>
				<input type="text" id="asal_sekolah" name="asal_sekolah"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div>
				<label for="tahun_lulus" class="block text-sm font-medium text-gray-700 mb-1">Tahun
					Lulus</label>
				<input type="text" id="tahun_lulus" name="tahun_lulus"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>
		</div>
	</div>

	<div class="mb-8">
		<h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Data Asrama</h3>
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<div>
				<label for="kamar_id" class="block text-sm font-medium text-gray-700 mb-1">Kamar (Asrama)</label>
				<select id="kamar_id" name="kamar_id"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
					<option value="">Pilih Kamar</option>
					<?php foreach ($kamars as $kamar): ?>
						<option value="<?= $kamar['id'] ?>">
							<?= $kamar['nomor'] ?> - <?= $kamar['nama_asrama'] ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="kamar_detail" class="block text-sm font-medium text-gray-700 mb-1">Nomor Kamar</label>
				<input type="text" id="kamar_detail" name="kamar_detail"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>
		</div>
	</div>

	<div class="mb-8">
		<h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Status Santri</h3>
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<div>
				<label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
				<select id="status" name="status"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
					<option value="Aktif">Aktif</option>
					<option value="Cuti">Cuti</option>
					<option value="Non Aktif">Non-Aktif</option>
				</select>
			</div>
		</div>
	</div>

	<div class="mb-8">
		<h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Dokumen Pendukung</h3>
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Kartu Keluarga</label>
				<div
					class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
					<div class="space-y-1 text-center">
						<svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
							viewBox="0 0 48 48" aria-hidden="true">
							<path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
								stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
						</svg>
						<div class="flex text-sm text-gray-600">
							<label for="kartu_keluarga"
								class="relative cursor-pointer bg-white rounded-md font-medium text-primary hover:text-secondary focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary">
								<span>Upload file</span>
								<input id="kartu_keluarga" name="kartu_keluarga" type="file" class="sr-only">
							</label>
							<p class="pl-1">atau drag and drop</p>
						</div>
						<p class="text-xs text-gray-500">PDF, JPG, PNG maksimal 2MB</p>
					</div>
				</div>
			</div>

			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Akta Kelahiran</label>
				<div
					class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
					<div class="space-y-1 text-center">
						<svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
							viewBox="0 0 48 48" aria-hidden="true">
							<path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
								stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
						</svg>
						<div class="flex text-sm text-gray-600">
							<label for="akta_kelahiran"
								class="relative cursor-pointer bg-white rounded-md font-medium text-primary hover:text-secondary focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary">
								<span>Upload file</span>
								<input id="akta_kelahiran" name="akta_kelahiran" type="file" class="sr-only">
							</label>
							<p class="pl-1">atau drag and drop</p>
						</div>
						<p class="text-xs text-gray-500">PDF, JPG, PNG maksimal 2MB</p>
					</div>
				</div>
			</div>

			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Ijazah Terakhir</label>
				<div
					class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
					<div class="space-y-1 text-center">
						<svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
							viewBox="0 0 48 48" aria-hidden="true">
							<path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
								stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
						</svg>
						<div class="flex text-sm text-gray-600">
							<label for="ijazah_terakhir"
								class="relative cursor-pointer bg-white rounded-md font-medium text-primary hover:text-secondary focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary">
								<span>Upload file</span>
								<input id="ijazah_terakhir" name="ijazah_terakhir" type="file" class="sr-only">
							</label>
							<p class="pl-1">atau drag and drop</p>
						</div>
						<p class="text-xs text-gray-500">PDF, JPG, PNG maksimal 2MB</p>
					</div>
				</div>
			</div>

			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Foto 3x4</label>
				<div
					class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
					<div class="space-y-1 text-center">
						<svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
							viewBox="0 0 48 48" aria-hidden="true">
							<path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
								stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
						</svg>
						<div class="flex text-sm text-gray-600">
							<label for="foto_3x4"
								class="relative cursor-pointer bg-white rounded-md font-medium text-primary hover:text-secondary focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary">
								<span>Upload file</span>
								<input id="foto_3x4" name="foto_3x4" type="file" class="sr-only">
							</label>
							<p class="pl-1">atau drag and drop</p>
						</div>
						<p class="text-xs text-gray-500">JPG, PNG maksimal 1MB</p>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
		<button type="button" onclick="history.back()"
			class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
			Batal
		</button>
		<button type="submit"
			class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
			<svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24"
				stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
			</svg>
			Simpan Data Santri
		</button>
	</div>
	<?= form_close() ?>
</div>