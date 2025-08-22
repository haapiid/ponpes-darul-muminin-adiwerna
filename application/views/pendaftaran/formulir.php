<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto mt-20">
        <div class="mb-12">
            <div class="flex items-center justify-between relative">
                <div class="absolute top-1/2 left-0 right-0 h-1 bg-gray-200 -translate-y-1/2 z-0"></div>

                <div class="flex flex-col items-center relative z-10">
                    <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold shadow-lg">
                        1
                    </div>
                    <span class="mt-2 text-sm font-medium text-blue-600">Data Pribadi</span>
                </div>

                <div class="flex flex-col items-center relative z-10">
                    <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold">
                        2
                    </div>
                    <span class="mt-2 text-sm font-medium text-gray-500">Data Orang Tua</span>
                </div>

                <div class="flex flex-col items-center relative z-10">
                    <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold">
                        3
                    </div>
                    <span class="mt-2 text-sm font-medium text-gray-500">Pendidikan</span>
                </div>

                <div class="flex flex-col items-center relative z-10">
                    <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold">
                        4
                    </div>
                    <span class="mt-2 text-sm font-medium text-gray-500">Dokumen</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="p-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Formulir Pendaftaran</h2>
                <p class="text-gray-600 mb-8">Isi data dengan lengkap dan benar</p>

                <?php echo form_open_multipart('pendaftaran/proses', array('class' => 'space-y-6')); ?>

                <div class="border-b border-gray-200 pb-6 mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <span class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mr-3">1</span>
                        Data Pribadi Calon Santri
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                            <input type="text" id="nik" name="nik" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" placeholder="Nomor Induk Kependudukan" required maxlength="16" minlength="16" pattern="\d{16}" inputmode="numeric">
                            <span id="nik-warning" class="text-red-600 text-sm mt-1 hidden">NIK harus 16 digit angka.</span>
                        </div>

                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" placeholder="Nama sesuai akta kelahiran" required>
                        </div>

                        <div>
                            <label for="tempat_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                            <input type="text" id="tempat_lahir" name="tempat_lahir" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" placeholder="Kota kelahiran" required>
                        </div>

                        <div>
                            <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin</label>
                            <div class="flex space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="jenis_kelamin" value="L" class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300" checked>
                                    <span class="ml-2 text-gray-700">Laki-laki</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="jenis_kelamin" value="P" class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300">
                                    <span class="ml-2 text-gray-700">Perempuan</span>
                                </label>
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <label for="foto" class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                            <div class="flex items-center space-x-4">
                                <div class="flex-1">
                                    <input type="file" id="foto" name="foto" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition duration-300" accept="image/*" required>
                                </div>
                                <div class="text-sm text-gray-500">Format: JPG/PNG (max 2MB)</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-b border-gray-200 pb-6 mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <span class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mr-3">2</span>
                        Data Orang Tua/Wali
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nama_ayah" class="block text-sm font-medium text-gray-700 mb-1">Nama Ayah</label>
                            <input type="text" id="nama_ayah" name="nama_ayah" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" placeholder="Nama lengkap ayah" required>
                        </div>

                        <div>
                            <label for="pekerjaan_ayah" class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan Ayah</label>
                            <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" placeholder="Pekerjaan ayah" required>
                        </div>

                        <div>
                            <label for="nama_ibu" class="block text-sm font-medium text-gray-700 mb-1">Nama Ibu</label>
                            <input type="text" id="nama_ibu" name="nama_ibu" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" placeholder="Nama lengkap ibu" required>
                        </div>

                        <div>
                            <label for="pekerjaan_ibu" class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan Ibu</label>
                            <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" placeholder="Pekerjaan ibu" required>
                        </div>

                        <div class="md:col-span-2">
                            <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea id="alamat" name="alamat" rows="3" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" placeholder="Alamat tempat tinggal" required></textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label for="no_hp_orang_tua" class="block text-sm font-medium text-gray-700 mb-1">Nomor HP Orang Tua/Wali</label>
                            <input type="number" id="no_hp_orang_tua" name="no_hp_orang_tua" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" placeholder="Nomor yang bisa dihubungi" required>
                        </div>
                    </div>
                </div>

                <div class="border-b border-gray-200 pb-6 mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <span class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mr-3">3</span>
                        Data Pendidikan
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="program_id" class="block text-sm font-medium text-gray-700 mb-1">Program yang Dipilih</label>
                            <select id="program_id" name="program_id" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" required>
                                <option value="">Pilih Program</option>
                                <?php foreach ($programs as $program): ?>
                                    <option value="<?= $program['id'] ?>"><?= $program['nama'] ?> (<?= $program['tahun_ajaran'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label for="pendidikan_terakhir" class="block text-sm font-medium text-gray-700 mb-1">Pendidikan Terakhir</label>
                            <select id="pendidikan_terakhir" name="pendidikan_terakhir" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" required>
                                <option value="">Pilih Pendidikan</option>
                                <option value="SD">SD/MI</option>
                                <option value="SMP">SMP/MTs</option>
                                <option value="SMA">SMA/MA/SMK</option>
                            </select>
                        </div>

                        <div>
                            <label for="asal_sekolah" class="block text-sm font-medium text-gray-700 mb-1">Asal Sekolah</label>
                            <input type="text" id="asal_sekolah" name="asal_sekolah" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" placeholder="Nama sekolah sebelumnya" required>
                        </div>

                        <div>
                            <label for="tahun_lulus" class="block text-sm font-medium text-gray-700 mb-1">Tahun Lulus</label>
                            <input type="number" id="tahun_lulus" name="tahun_lulus" min="2000" max="<?= date('Y') ?>" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" placeholder="Tahun lulus" required>
                        </div>
                    </div>
                </div>

                <div class="pb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <span class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mr-3">4</span>
                        Upload Dokumen Pendukung
                    </h3>

                    <div class="space-y-6">
                        <div>
                            <label for="kartu_keluarga" class="block text-sm font-medium text-gray-700 mb-1">Kartu Keluarga (KK)</label>
                            <div class="flex items-center space-x-4">
                                <div class="flex-1">
                                    <input type="file" id="kartu_keluarga" name="kartu_keluarga" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition duration-300" accept=".jpg,.jpeg,.png,.pdf" required>
                                </div>
                                <div class="text-sm text-gray-500">Format: JPG/PNG/PDF (max 2MB)</div>
                            </div>
                        </div>

                        <div>
                            <label for="akta_kelahiran" class="block text-sm font-medium text-gray-700 mb-1">Akta Kelahiran</label>
                            <div class="flex items-center space-x-4">
                                <div class="flex-1">
                                    <input type="file" id="akta_kelahiran" name="akta_kelahiran" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition duration-300" accept=".jpg,.jpeg,.png,.pdf" required>
                                </div>
                                <div class="text-sm text-gray-500">Format: JPG/PNG/PDF (max 2MB)</div>
                            </div>
                        </div>

                        <div>
                            <label for="ijazah_terakhir" class="block text-sm font-medium text-gray-700 mb-1">Ijazah Terakhir</label>
                            <div class="flex items-center space-x-4">
                                <div class="flex-1">
                                    <input type="file" id="ijazah_terakhir" name="ijazah_terakhir" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition duration-300" accept=".jpg,.jpeg,.png,.pdf" required>
                                </div>
                                <div class="text-sm text-gray-500">Format: JPG/PNG/PDF (max 2MB)</div>
                            </div>
                        </div>

                        <div>
                            <label for="foto_3x4" class="block text-sm font-medium text-gray-700 mb-1">Foto 3x4</label>
                            <div class="flex items-center space-x-4">
                                <div class="flex-1">
                                    <input type="file" id="foto_3x4" name="foto_3x4" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition duration-300" accept="image/*" required>
                                </div>
                                <div class="text-sm text-gray-500">Format: JPG/PNG (max 2MB)</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full py-3 px-6 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-lg shadow-lg transition duration-300 transform hover:scale-[1.02]">
                        <i class="fas fa-paper-plane mr-2"></i> Kirim Pendaftaran
                    </button>
                </div>

                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>

<script>
    const nikInput = document.getElementById('nik');
    const warning = document.getElementById('nik-warning');

    nikInput.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '');

        if (this.value.length > 16) {
            this.value = this.value.slice(0, 16);
        }

        if (this.value.length !== 16) {
            warning.classList.remove('hidden');
        } else {
            warning.classList.add('hidden');
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        const steps = document.querySelectorAll('.flex.flex-col.items-center.relative.z-10');

        form.addEventListener('submit', function(e) {});

    });
</script>