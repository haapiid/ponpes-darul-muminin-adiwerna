<?php if ($this->session->flashdata('error')): ?>
	<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
		<strong class="font-bold">Peringatan!</strong>
		<span class="block sm:inline"><?= $this->session->flashdata('error'); ?></span>
	</div>
<?php endif; ?>
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
	<div>
		<h1 class="text-2xl font-bold text-gray-900">Edit Data Santri</h1>
		<p class="mt-1 text-sm text-gray-500">Perbarui informasi data santri</p>
	</div>
	<div class="mt-4 md:mt-0 flex space-x-3">
		<a href="<?= base_url('santri/lihat/' . $santri['id']) ?>"
			class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
			<svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none"
				viewBox="0 0 24 24" stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
			</svg>
			Lihat Data
		</a>
		<a href="<?= base_url('santri') ?>"
			class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
			<svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none"
				viewBox="0 0 24 24" stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
			</svg>
			Kembali
		</a>
	</div>
</div>

<div class="bg-white shadow rounded-lg p-6">
	<?= form_open_multipart('santri/edit/' . $santri['id']) ?>
	<div class="mb-8">
		<h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Data Pribadi</h3>
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<div>
				<label for="nis" class="block text-sm font-medium text-gray-700 mb-1">NIS</label>
				<input type="text" id="nis" name="nis" value="<?= set_value('nis', $santri['nis']) ?>"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
				<?= form_error('nis', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
			</div>

			<div>
				<label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
				<input type="text" id="nama" name="nama" value="<?= set_value('nama', $santri['nama']) ?>"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
				<?= form_error('nama', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
			</div>

			<div>
				<label for="nik" class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
				<input type="text" id="nik" name="nik" value="<?= set_value('nik', $santri['nik']) ?>"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div>
				<label for="tempat_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
				<input type="text" id="tempat_lahir" name="tempat_lahir"
					value="<?= set_value('tempat_lahir', $santri['tempat_lahir']) ?>"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div>
				<label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
				<input type="date" id="tanggal_lahir" name="tanggal_lahir"
					value="<?= set_value('tanggal_lahir', $santri['tanggal_lahir']) ?>"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
				<div class="mt-1 space-y-2">
					<div class="flex items-center">
						<input id="laki" name="jenis_kelamin" type="radio" value="L" <?= set_radio('jenis_kelamin', 'L', $santri['jenis_kelamin'] == 'L') ?>
							class="h-4 w-4 text-primary focus:ring-primary border-gray-300">
						<label for="laki" class="ml-2 block text-sm text-gray-700">Laki-laki</label>
					</div>
					<div class="flex items-center">
						<input id="perempuan" name="jenis_kelamin" type="radio" value="P" <?= set_radio('jenis_kelamin', 'P', $santri['jenis_kelamin'] == 'P') ?>
							class="h-4 w-4 text-primary focus:ring-primary border-gray-300">
						<label for="perempuan" class="ml-2 block text-sm text-gray-700">Perempuan</label>
					</div>
				</div>
			</div>

			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Foto Profil</label>
				<div class="mt-1 flex items-center">
					<div class="relative">
						<img class="h-16 w-16 rounded-full object-cover"
							src="<?= $santri['foto'] ? base_url('uploads/santri/' . $santri['foto']) : 'https://randomuser.me/api/portraits/men/1.jpg' ?>"
							alt="Foto Santri">
						<div
							class="absolute inset-0 rounded-full flex items-center justify-center bg-black bg-opacity-50 opacity-0 hover:opacity-100 transition-opacity">
							<span class="text-white text-xs font-medium">Ganti Foto</span>
						</div>
					</div>
					<div class="ml-4 flex items-center">
						<input type="file" name="foto" id="foto" class="hidden">
						<button type="button" onclick="document.getElementById('foto').click()"
							class="ml-3 bg-white py-1 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
							Pilih Foto
						</button>
						<?php if ($santri['foto']): ?>
							<label class="ml-3 flex items-center text-sm text-gray-500">
								<input type="checkbox" name="hapus_foto"
									class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
								<span class="ml-2">Hapus foto</span>
							</label>
						<?php endif; ?>
					</div>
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
					value="<?= set_value('nama_ayah', $santri['nama_ayah']) ?>"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div>
				<label for="pekerjaan_ayah" class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan Ayah</label>
				<input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah"
					value="<?= set_value('pekerjaan_ayah', $santri['pekerjaan_ayah']) ?>"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div>
				<label for="nama_ibu" class="block text-sm font-medium text-gray-700 mb-1">Nama Ibu</label>
				<input type="text" id="nama_ibu" name="nama_ibu"
					value="<?= set_value('nama_ibu', $santri['nama_ibu']) ?>"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div>
				<label for="pekerjaan_ibu" class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan Ibu</label>
				<input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu"
					value="<?= set_value('pekerjaan_ibu', $santri['pekerjaan_ibu']) ?>"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div class="md:col-span-2">
				<label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
				<textarea id="alamat" name="alamat" rows="3"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"><?= set_value('alamat', $santri['alamat']) ?></textarea>
			</div>

			<div>
				<label for="no_hp_orang_tua" class="block text-sm font-medium text-gray-700 mb-1">No. HP Orang
					Tua</label>
				<input type="text" id="no_hp_orang_tua" name="no_hp_orang_tua"
					value="<?= set_value('no_hp_orang_tua', $santri['no_hp_orang_tua']) ?>"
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
						<option value="<?= $program['id'] ?>" <?= set_select('program_id', $program['id'], $program['id'] == $santri['program_id']) ?>>
							<?= $program['nama'] ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="pengajar_id" class="block text-sm font-medium text-gray-700 mb-1">Pengajar</label>
				<select id="pengajar_id" name="pengajar_id"
					class="select2 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
					<option value="">Pilih Pengajar</option>
					<?php foreach ($pengajars as $pengajar): ?>
						<option value="<?= $pengajar['id'] ?>" <?= set_select('pengajar_id', $pengajar['id'], $pengajar['id'] == $santri['pengajar_id']) ?>>
							<?= $pengajar['nama'] ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="pendidikan_terakhir" class="block text-sm font-medium text-gray-700 mb-1">Pendidikan
					Terakhir</label>
				<select id="pendidikan_terakhir" name="pendidikan_terakhir"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
					<option value="">Pilih Pendidikan</option>
					<option value="sd" <?= set_select('pendidikan_terakhir', 'sd', $santri['pendidikan_terakhir'] == 'sd') ?>>SD/MI</option>
					<option value="smp" <?= set_select('pendidikan_terakhir', 'smp', $santri['pendidikan_terakhir'] == 'smp') ?>>SMP/MTs</option>
					<option value="sma" <?= set_select('pendidikan_terakhir', 'sma', $santri['pendidikan_terakhir'] == 'sma') ?>>SMA/MA</option>
				</select>
			</div>

			<div>
				<label for="asal_sekolah" class="block text-sm font-medium text-gray-700 mb-1">Asal Sekolah</label>
				<input type="text" id="asal_sekolah" name="asal_sekolah"
					value="<?= set_value('asal_sekolah', $santri['asal_sekolah']) ?>"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>

			<div>
				<label for="tahun_lulus" class="block text-sm font-medium text-gray-700 mb-1">Tahun Lulus</label>
				<input type="text" id="tahun_lulus" name="tahun_lulus"
					value="<?= set_value('tahun_lulus', $santri['tahun_lulus']) ?>"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
			</div>
		</div>
	</div>

	<div class="mb-8">
		<h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Data Asrama</h3>
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<div>
				<label for="kamar_id" class="block text-sm font-medium text-gray-700 mb-1">Kamar (Asrama)</label>
				<select id="kamar_id" name="kamar_id" required
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
					<option value="">Pilih Kamar</option>
					<?php foreach ($kamars as $kamar): ?>
						<option value="<?= $kamar['id'] ?>" <?= set_select('kamar_id', $kamar['id'], $kamar['id'] == $santri['kamar_id']) ?>>
							<?= $kamar['nomor'] ?> - <?= $kamar['nama_asrama'] ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
				<select id="status" name="status"
					class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
					<option value="Aktif" <?= set_select('status', 'Aktif', $santri['status'] == 'Aktif') ?>>Aktif</option>
					<option value="Cuti" <?= set_select('status', 'Cuti', $santri['status'] == 'Cuti') ?>>Cuti</option>
					<option value="Non Aktif" <?= set_select('status', 'Non Aktif', $santri['status'] == 'Non Aktif') ?>>
						Non-Aktif</option>
				</select>
			</div>
		</div>
	</div>

	<div class="mb-8">
		<h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Dokumen Pendukung</h3>
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Kartu Keluarga</label>
				<?= document_upload('kartu_keluarga', $santri['kartu_keluarga']) ?>
			</div>

			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Akta Kelahiran</label>
				<?= document_upload('akta_kelahiran', $santri['akta_kelahiran']) ?>
			</div>

			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Ijazah Terakhir</label>
				<?= document_upload('ijazah_terakhir', $santri['ijazah_terakhir']) ?>
			</div>

			<div>
				<label class="block text-sm font-medium text-gray-700 mb-1">Foto 3x4</label>
				<?= document_upload('foto_3x4', $santri['foto_3x4']) ?>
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
			Simpan Perubahan
		</button>
	</div>
	<?= form_close() ?>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
	$(document).ready(function () {
		$('#pengajar_id').select2({
			placeholder: 'Pilih Pengajar',
			allowClear: true,
			width: '100%'
		});
	});
</script>