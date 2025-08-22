<div class="container mx-auto px-4 py-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Tambah Kegiatan Baru</h1>
            <p class="mt-2 text-gray-600">Isi formulir berikut untuk menambahkan kegiatan baru</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="<?= base_url('administrator/kegiatan') ?>"
                class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar
            </a>
        </div>
    </div>

    <!-- Form Section -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <?= form_open_multipart('kegiatan/store', ['class' => 'p-6']) ?>

        <!-- Error Message -->
        <?php if (validation_errors() || $this->session->flashdata('error')): ?>
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Terjadi kesalahan:</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="list-disc pl-5 space-y-1">
                                <?php foreach (validation_errors_array() as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                                <?php if ($this->session->flashdata('error')): ?>
                                    <li><?= $this->session->flashdata('error') ?></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800"><?= $this->session->flashdata('success') ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <!-- Left Column -->
            <div class="space-y-6">
                <div>
                    <label for="nama_kegiatan" class="block text-sm font-medium text-gray-700 mb-1">Nama Kegiatan <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama_kegiatan" id="nama_kegiatan" value="<?= set_value('nama_kegiatan') ?>"
                        class="w-full px-3 py-2 border <?= form_error('nama_kegiatan') ? 'border-red-300' : 'border-gray-300' ?> rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                        required>
                </div>

                <div>
                    <label for="jenis_kegiatan" class="block text-sm font-medium text-gray-700 mb-1">Jenis Kegiatan
                        <span class="text-red-500">*</span></label>
                    <select name="jenis_kegiatan" id="jenis_kegiatan"
                        class="w-full px-3 py-2 border <?= form_error('jenis_kegiatan') ? 'border-red-300' : 'border-gray-300' ?> rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                        required>
                        <option value="">Pilih Jenis</option>
                        <?php foreach ($jenis_options as $key => $value): ?>
                            <option value="<?= $key ?>" <?= set_select('jenis_kegiatan', $key) ?>><?= $value ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai <span
                            class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                        value="<?= set_value('tanggal_mulai', date('Y-m-d')) ?>"
                        class="w-full px-3 py-2 border <?= form_error('tanggal_mulai') ? 'border-red-300' : 'border-gray-300' ?> rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                        required>
                </div>

                <div>
                    <label for="waktu_mulai" class="block text-sm font-medium text-gray-700 mb-1">Waktu Mulai <span
                            class="text-red-500">*</span></label>
                    <input type="time" name="waktu_mulai" id="waktu_mulai"
                        value="<?= set_value('waktu_mulai', '08:00') ?>"
                        class="w-full px-3 py-2 border <?= form_error('waktu_mulai') ? 'border-red-300' : 'border-gray-300' ?> rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                        required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hari Pelaksanaan</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <?php
                        $days = [
                            'senin' => 'Senin',
                            'selasa' => 'Selasa',
                            'rabu' => 'Rabu',
                            'kamis' => 'Kamis',
                            'jumat' => 'Jumat',
                            'sabtu' => 'Sabtu',
                            'minggu' => 'Minggu'
                        ];
                        $selected_days = explode(',', set_value('hari_pelaksanaan', ''));
                        ?>
                        <?php foreach ($days as $key => $day): ?>
                            <div class="flex items-center">
                                <input type="checkbox" id="hari_<?= $key ?>" name="hari_pelaksanaan[]" value="<?= $key ?>"
                                    <?= in_array($key, $selected_days) ? 'checked' : '' ?>
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="hari_<?= $key ?>" class="ml-2 block text-sm text-gray-700"><?= $day ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <div>
                    <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal
                        Selesai</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                        value="<?= set_value('tanggal_selesai') ?>"
                        class="w-full px-3 py-2 border <?= form_error('tanggal_selesai') ? 'border-red-300' : 'border-gray-300' ?> rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>

                <div>
                    <label for="waktu_selesai" class="block text-sm font-medium text-gray-700 mb-1">Waktu Selesai <span
                            class="text-red-500">*</span></label>
                    <input type="time" name="waktu_selesai" id="waktu_selesai"
                        value="<?= set_value('waktu_selesai', '10:00') ?>"
                        class="w-full px-3 py-2 border <?= form_error('waktu_selesai') ? 'border-red-300' : 'border-gray-300' ?> rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                        required>
                </div>

                <div>
                    <label for="peserta" class="block text-sm font-medium text-gray-700 mb-1">Peserta</label>
                    <input type="text" name="peserta" id="peserta" value="<?= set_value('peserta') ?>"
                        class="w-full px-3 py-2 border <?= form_error('peserta') ? 'border-red-300' : 'border-gray-300' ?> rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>

                <div>
                    <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                    <div class="mt-1 flex items-center">
                        <div id="image-preview" class="inline-block h-32 w-32 rounded-lg overflow-hidden bg-gray-100">
                            <?php if (isset($gambar_preview) && $gambar_preview): ?>
                                <img src="<?= $gambar_preview ?>" class="h-full w-full object-cover" alt="Preview">
                            <?php else: ?>
                                <svg class="h-full w-full text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M4 4h7V2H4a2 2 0 00-2 2v7h2V4zm6 9l-4 5h12l-3-4-2.03 2.71L10 13zm7-4.5a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />
                                </svg>
                            <?php endif; ?>
                        </div>
                        <div class="ml-4">
                            <input type="file" name="gambar" id="gambar" class="hidden" accept="image/*"
                                onchange="previewImage(this)">
                            <button type="button" onclick="document.getElementById('gambar').click()"
                                class="bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Pilih Gambar
                            </button>
                            <p class="mt-1 text-xs text-gray-500">JPG, PNG maksimal 2MB</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3"
                        class="w-full px-3 py-2 border <?= form_error('deskripsi') ? 'border-red-300' : 'border-gray-300' ?> rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"><?= set_value('deskripsi') ?></textarea>
                </div>
            </div>
        </div>

        <div class="mt-8 border-t border-gray-200 pt-6">
            <div class="flex justify-end">
                <a href="<?= base_url('administrator/kegiatan') ?>"
                    class="bg-white py-2 px-4 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Batal
                </a>
                <button type="submit"
                    class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Simpan Kegiatan
                </button>
            </div>
        </div>
        <?= form_close() ?>
    </div>
</div>

<script>
    function previewImage(input) {
        const preview = document.getElementById('image-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.innerHTML = `<img class="h-full w-full object-cover" src="${e.target.result}" alt="Preview">`;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>