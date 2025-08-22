<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Tambah Asrama Baru</h1>
        <p class="mt-1 text-sm text-gray-500">Isi formulir berikut untuk menambahkan asrama baru</p>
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

<div class="card">
    <?= form_open_multipart('asrama/tambah_asrama') ?>
        <div class="px-6 py-4 space-y-6">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-6">
                <div class="sm:col-span-3">
                    <label for="nama" class="block text-sm font-medium text-gray-700">Nama Asrama</label>
                    <input type="text" name="nama" id="nama" autocomplete="nama"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                    <?= form_error('nama', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
                </div>

                <div class="sm:col-span-3">
                    <label for="kode_asrama" class="block text-sm font-medium text-gray-700">Kode Asrama</label>
                    <input type="text" name="kode_asrama" id="kode_asrama" autocomplete="kode_asrama"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                    <?= form_error('kode_asrama', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
                </div>

                <div class="sm:col-span-6">
                    <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="2"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"></textarea>
                </div>

                <div class="sm:col-span-2">
                    <label for="jumlah_lantai" class="block text-sm font-medium text-gray-700">Jumlah Lantai</label>
                    <input type="number" name="jumlah_lantai" id="jumlah_lantai" min="1"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                </div>

                <div class="sm:col-span-2">
                    <label for="kamar_per_lantai" class="block text-sm font-medium text-gray-700">Kamar per
                        Lantai</label>
                    <input type="number" name="kamar_per_lantai" id="kamar_per_lantai" min="1"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                </div>

                <div class="sm:col-span-2">
                    <label for="kapasitas" class="block text-sm font-medium text-gray-700">Kapasitas per
                        Kamar</label>
                    <select id="kapasitas" name="kapasitas"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <option value="2">2 Orang</option>
                        <option value="3">3 Orang</option>
                        <option value="4">4 Orang</option>
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label for="jenis_asrama" class="block text-sm font-medium text-gray-700">Jenis
                        Asrama</label>
                    <select id="jenis_asrama" name="jenis_asrama"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <option value="Putra">Putra</option>
                        <option value="Putri">Putri</option>
                        <option value="Campur">Campur</option>
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select id="status" name="status"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <option value="Aktif">Aktif</option>
                        <option value="Dalam Perbaikan">Dalam Perbaikan</option>
                        <option value="Non-Aktif">Non-Aktif</option>
                    </select>
                </div>

                <div class="sm:col-span-6">
                    <label class="block text-sm font-medium text-gray-700">Foto Asrama</label>
                    <div class="mt-2 flex items-center">
                        <span class="inline-block h-12 w-12 rounded-full overflow-hidden bg-gray-100">
                            <svg class="h-full w-full text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </span>
                        <input type="file" name="foto_asrama" id="foto_asrama" class="hidden">
                        <button type="button" onclick="document.getElementById('foto_asrama').click()"
                            class="ml-5 bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                            Pilih Gambar
                        </button>
                    </div>
                </div>

                <div class="sm:col-span-6">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan Tambahan</label>
                    <textarea id="keterangan" name="keterangan" rows="3"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"></textarea>
                </div>
            </div>
        </div>

        <div class="px-6 py-3 bg-gray-50 text-right">
            <button type="submit"
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                Simpan Asrama
            </button>
        </div>
    <?= form_close() ?>
</div>