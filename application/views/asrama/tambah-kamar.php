<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Tambah Kamar Asrama</h1>
        <p class="mt-1 text-sm text-gray-500">Isi formulir berikut untuk menambahkan kamar baru</p>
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
    <?= form_open('asrama/tambah_kamar') ?>
        <div class="px-6 py-4 space-y-6">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-6">
                <div class="sm:col-span-3">
                    <label for="nomor" class="block text-sm font-medium text-gray-700">Nomor Kamar</label>
                    <input type="text" name="nomor" id="nomor" autocomplete="nomor"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                    <?= form_error('nomor', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
                </div>

                <div class="sm:col-span-3">
                    <label for="asrama_id" class="block text-sm font-medium text-gray-700">Asrama</label>
                    <select id="asrama_id" name="asrama_id" autocomplete="asrama_id"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <option value="">Pilih Asrama</option>
                        <?php foreach ($asrama_list as $a): ?>
                        <option value="<?= $a['id'] ?>"><?= $a['nama'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= form_error('asrama_id', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
                </div>

                <div class="sm:col-span-3">
                    <label for="kapasitas" class="block text-sm font-medium text-gray-700">Kapasitas Kamar</label>
                    <select id="kapasitas" name="kapasitas" autocomplete="kapasitas"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <option value="">Pilih Kapasitas</option>
                        <option value="2">2 Orang</option>
                        <option value="3">3 Orang</option>
                        <option value="4">4 Orang</option>
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label for="status" class="block text-sm font-medium text-gray-700">Status Kamar</label>
                    <select id="status" name="status" autocomplete="status"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Dalam Perbaikan">Dalam Perbaikan</option>
                        <option value="Tidak Tersedia">Tidak Tersedia</option>
                    </select>
                </div>

                <div class="sm:col-span-6">
                    <label class="block text-sm font-medium text-gray-700">Fasilitas Kamar</label>
                    <div class="mt-2 grid grid-cols-2 gap-4 sm:grid-cols-3">
                        <div class="flex items-center">
                            <input id="bed" name="fasilitas[]" type="checkbox" value="Kasur"
                                class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                            <label for="bed" class="ml-2 block text-sm text-gray-700">Kasur</label>
                        </div>
                        <div class="flex items-center">
                            <input id="wardrobe" name="fasilitas[]" type="checkbox" value="Lemari"
                                class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                            <label for="wardrobe" class="ml-2 block text-sm text-gray-700">Lemari</label>
                        </div>
                        <div class="flex items-center">
                            <input id="fan" name="fasilitas[]" type="checkbox" value="Kipas Angin"
                                class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                            <label for="fan" class="ml-2 block text-sm text-gray-700">Kipas Angin</label>
                        </div>
                        <div class="flex items-center">
                            <input id="table" name="fasilitas[]" type="checkbox" value="Meja Belajar"
                                class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                            <label for="table" class="ml-2 block text-sm text-gray-700">Meja Belajar</label>
                        </div>
                        <div class="flex items-center">
                            <input id="chair" name="fasilitas[]" type="checkbox" value="Kursi"
                                class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                            <label for="chair" class="ml-2 block text-sm text-gray-700">Kursi</label>
                        </div>
                        <div class="flex items-center">
                            <input id="lamp" name="fasilitas[]" type="checkbox" value="Lampu"
                                class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                            <label for="lamp" class="ml-2 block text-sm text-gray-700">Lampu</label>
                        </div>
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
                Simpan Kamar
            </button>
        </div>
    <?= form_close() ?>
</div>