<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Edit Pendaftaran</h1>
        <p class="mt-2 text-sm text-gray-600">Perbarui data pendaftaran santri</p>
    </div>
    <div class="mt-4 md:mt-0">
        <a href="<?= base_url('pendaftaran/detail/' . $pendaftaran['id']) ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <form action="<?= base_url('pendaftaran/proses_edit/' . $pendaftaran['id']) ?>" method="POST" enctype="multipart/form-data">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mr-3">1</span>
                Data Pribadi Calon Santri
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                    <input type="text" id="nik" name="nik" value="<?= $pendaftaran['nik'] ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200" placeholder="Nomor Induk Kependudukan" required maxlength="16" minlength="16" pattern="\d{16}" inputmode="numeric">
                    <span id="nik-warning" class="text-red-600 text-sm mt-1 hidden">NIK harus 16 digit angka.</span>
                </div>

                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" value="<?= $pendaftaran['nama'] ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200" placeholder="Nama sesuai akta kelahiran" required>
                </div>

                <div>
                    <label for="tempat_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                    <input type="text" id="tempat_lahir" name="tempat_lahir" value="<?= $pendaftaran['tempat_lahir'] ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200" placeholder="Kota kelahiran" required>
                </div>

                <div>
                    <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= $pendaftaran['tanggal_lahir'] ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin</label>
                    <div class="flex space-x-4">
                        <label class="inline-flex items-center">
                            <input type="radio" name="jenis_kelamin" value="L" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300" <?= $pendaftaran['jenis_kelamin'] == 'L' ? 'checked' : '' ?>>
                            <span class="ml-2 text-gray-700">Laki-laki</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="jenis_kelamin" value="P" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300" <?= $pendaftaran['jenis_kelamin'] == 'P' ? 'checked' : '' ?>>
                            <span class="ml-2 text-gray-700">Perempuan</span>
                        </label>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label for="foto" class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0">
                            <img class="h-12 w-12 rounded-full object-cover" src="<?= base_url('uploads/pendaftaran/foto/' . $pendaftaran['foto']) ?>" alt="<?= $pendaftaran['nama'] ?>" onerror="this.src='<?= base_url('assets/img/default-avatar.png') ?>'">
                        </div>
                        <div class="flex-1">
                            <input type="file" id="foto" name="foto" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition duration-200" accept="image/*">
                        </div>
                        <div class="text-sm text-gray-500">Format: JPG/PNG (max 2MB)</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mr-3">2</span>
                Data Orang Tua/Wali
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nama_ayah" class="block text-sm font-medium text-gray-700 mb-1">Nama Ayah</label>
                    <input type="text" id="nama_ayah" name="nama_ayah" value="<?= $pendaftaran['nama_ayah'] ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200" placeholder="Nama lengkap ayah" required>
                </div>

                <div>
                    <label for="pekerjaan_ayah" class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan Ayah</label>
                    <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" value="<?= $pendaftaran['pekerjaan_ayah'] ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200" placeholder="Pekerjaan ayah" required>
                </div>

                <div>
                    <label for="nama_ibu" class="block text-sm font-medium text-gray-700 mb-1">Nama Ibu</label>
                    <input type="text" id="nama_ibu" name="nama_ibu" value="<?= $pendaftaran['nama_ibu'] ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200" placeholder="Nama lengkap ibu" required>
                </div>

                <div>
                    <label for="pekerjaan_ibu" class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan Ibu</label>
                    <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" value="<?= $pendaftaran['pekerjaan_ibu'] ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200" placeholder="Pekerjaan ibu" required>
                </div>

                <div class="md:col-span-2">
                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="3" class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200" placeholder="Alamat tempat tinggal" required><?= $pendaftaran['alamat'] ?></textarea>
                </div>

                <div class="md:col-span-2">
                    <label for="no_hp_orang_tua" class="block text-sm font-medium text-gray-700 mb-1">Nomor HP Orang Tua/Wali</label>
                    <input type="number" id="no_hp_orang_tua" name="no_hp_orang_tua" value="<?= $pendaftaran['no_hp_orang_tua'] ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200" placeholder="Nomor yang bisa dihubungi" required>
                </div>
            </div>
        </div>

        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mr-3">3</span>
                Data Pendidikan
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="program_id" class="block text-sm font-medium text-gray-700 mb-1">Program yang Dipilih</label>
                    <select id="program_id" name="program_id" class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200" required>
                        <option value="">Pilih Program</option>
                        <?php foreach ($programs as $program): ?>
                            <option value="<?= $program['id'] ?>" <?= $pendaftaran['program_id'] == $program['id'] ? 'selected' : '' ?>><?= $program['nama'] ?> (<?= $program['tahun_ajaran'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status Pendaftaran</label>
                    <select id="status" name="status" class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200" required>
                        <option value="Baru" <?= $pendaftaran['status'] == 'Baru' ? 'selected' : '' ?>>Baru</option>
                        <option value="Diterima" <?= $pendaftaran['status'] == 'Diterima' ? 'selected' : '' ?>>Diterima</option>
                    </select>
                </div>

                <div>
                    <label for="pendidikan_terakhir" class="block text-sm font-medium text-gray-700 mb-1">Pendidikan Terakhir</label>
                    <select id="pendidikan_terakhir" name="pendidikan_terakhir" class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200" required>
                        <option value="">Pilih Pendidikan</option>
                        <option value="SD" <?= $pendaftaran['pendidikan_terakhir'] == 'SD' ? 'selected' : '' ?>>SD/MI</option>
                        <option value="SMP" <?= $pendaftaran['pendidikan_terakhir'] == 'SMP' ? 'selected' : '' ?>>SMP/MTs</option>
                        <option value="SMA" <?= $pendaftaran['pendidikan_terakhir'] == 'SMA' ? 'selected' : '' ?>>SMA/MA/SMK</option>
                    </select>
                </div>

                <div>
                    <label for="asal_sekolah" class="block text-sm font-medium text-gray-700 mb-1">Asal Sekolah</label>
                    <input type="text" id="asal_sekolah" name="asal_sekolah" value="<?= $pendaftaran['asal_sekolah'] ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200" placeholder="Nama sekolah sebelumnya" required>
                </div>

                <div>
                    <label for="tahun_lulus" class="block text-sm font-medium text-gray-700 mb-1">Tahun Lulus</label>
                    <input type="number" id="tahun_lulus" name="tahun_lulus" value="<?= $pendaftaran['tahun_lulus'] ?>" min="2000" max="<?= date('Y') ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200" placeholder="Tahun lulus" required>
                </div>
            </div>
        </div>

        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mr-3">4</span>
                Dokumen Pendukung
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kartu Keluarga (KK)</label>
                    <div class="flex items-center space-x-4 mb-2">
                        <?php if ($pendaftaran['kartu_keluarga']): ?>
                            <a href="<?= base_url('uploads/pendaftaran/kartu_keluarga/' . $pendaftaran['kartu_keluarga']) ?>" target="_blank" class="text-sm font-medium text-blue-600 hover:text-blue-500">
                                Lihat Dokumen
                            </a>
                        <?php else: ?>
                            <span class="text-sm text-gray-500">Belum diupload</span>
                        <?php endif; ?>
                    </div>
                    <input type="file" id="kartu_keluarga" name="kartu_keluarga" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition duration-200" accept=".jpg,.jpeg,.png,.pdf">
                    <p class="mt-1 text-xs text-gray-500">PDF, JPG, PNG maksimal 2MB</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Akta Kelahiran</label>
                    <div class="flex items-center space-x-4 mb-2">
                        <?php if ($pendaftaran['akta_kelahiran']): ?>
                            <a href="<?= base_url('uploads/pendaftaran/akta_kelahiran/' . $pendaftaran['akta_kelahiran']) ?>" target="_blank" class="text-sm font-medium text-blue-600 hover:text-blue-500">
                                Lihat Dokumen
                            </a>
                        <?php else: ?>
                            <span class="text-sm text-gray-500">Belum diupload</span>
                        <?php endif; ?>
                    </div>
                    <input type="file" id="akta_kelahiran" name="akta_kelahiran" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition duration-200" accept=".jpg,.jpeg,.png,.pdf">
                    <p class="mt-1 text-xs text-gray-500">PDF, JPG, PNG maksimal 2MB</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ijazah Terakhir</label>
                    <div class="flex items-center space-x-4 mb-2">
                        <?php if ($pendaftaran['ijazah_terakhir']): ?>
                            <a href="<?= base_url('uploads/pendaftaran/ijazah_terakhir/' . $pendaftaran['ijazah_terakhir']) ?>" target="_blank" class="text-sm font-medium text-blue-600 hover:text-blue-500">
                                Lihat Dokumen
                            </a>
                        <?php else: ?>
                            <span class="text-sm text-gray-500">Belum diupload</span>
                        <?php endif; ?>
                    </div>
                    <input type="file" id="ijazah_terakhir" name="ijazah_terakhir" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition duration-200" accept=".jpg,.jpeg,.png,.pdf">
                    <p class="mt-1 text-xs text-gray-500">PDF, JPG, PNG maksimal 2MB</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto 3x4</label>
                    <div class="flex items-center space-x-4 mb-2">
                        <?php if ($pendaftaran['foto_3x4']): ?>
                            <a href="<?= base_url('uploads/pendaftaran/foto_3x4/' . $pendaftaran['foto_3x4']) ?>" target="_blank" class="text-sm font-medium text-blue-600 hover:text-blue-500">
                                Lihat Dokumen
                            </a>
                        <?php else: ?>
                            <span class="text-sm text-gray-500">Belum diupload</span>
                        <?php endif; ?>
                    </div>
                    <input type="file" id="foto_3x4" name="foto_3x4" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition duration-200" accept="image/*">
                    <p class="mt-1 text-xs text-gray-500">JPG, PNG maksimal 1MB</p>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
            <button type="button" onclick="history.back()" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                Batal
            </button>
            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
<script>
    const nikInput = document.getElementById('nik');
    const nikWarning = document.getElementById('nik-warning');

    nikInput.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '');
        if (this.value.length > 16) {
            this.value = this.value.slice(0, 16);
        }

        if (this.value.length !== 16) {
            nikWarning.classList.remove('hidden');
        } else {
            nikWarning.classList.add('hidden');
        }
    });
</script>