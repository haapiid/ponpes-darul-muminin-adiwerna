<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Edit Data Kamar</h1>
        <p class="mt-1 text-sm text-gray-500">Perbarui informasi kamar asrama</p>
    </div>
    <div class="mt-4 md:mt-0">
        <a href="<?= base_url('asrama') ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar
        </a>
    </div>
</div>

<div class="card">
    <?= form_open('asrama/edit_kamar/'.$kamar['id']) ?>
        <div class="px-6 py-4 space-y-6">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-6">
                <div class="sm:col-span-3">
                    <label for="nomor" class="block text-sm font-medium text-gray-700">Nomor Kamar</label>
                    <input type="text" name="nomor" id="nomor" value="<?= set_value('nomor', $kamar['nomor']) ?>" autocomplete="nomor"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                    <?= form_error('nomor', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
                </div>

                <div class="sm:col-span-3">
                    <label for="asrama_id" class="block text-sm font-medium text-gray-700">Asrama</label>
                    <select id="asrama_id" name="asrama_id" autocomplete="asrama_id"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <option value="">Pilih Asrama</option>
                        <?php foreach ($asrama_list as $a): ?>
                        <option value="<?= $a['id'] ?>" <?= set_select('asrama_id', $a['id'], $a['id'] == $kamar['asrama_id']) ?>>
                            <?= $a['nama'] ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?= form_error('asrama_id', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
                </div>

                <div class="sm:col-span-3">
                    <label for="kapasitas" class="block text-sm font-medium text-gray-700">Kapasitas Kamar</label>
                    <select id="kapasitas" name="kapasitas" autocomplete="kapasitas"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <option value="2" <?= set_select('kapasitas', '2', $kamar['kapasitas'] == 2) ?>>2 Orang</option>
                        <option value="3" <?= set_select('kapasitas', '3', $kamar['kapasitas'] == 3) ?>>3 Orang</option>
                        <option value="4" <?= set_select('kapasitas', '4', $kamar['kapasitas'] == 4) ?>>4 Orang</option>
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label for="status" class="block text-sm font-medium text-gray-700">Status Kamar</label>
                    <select id="status" name="status" autocomplete="status"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <option value="Tersedia" <?= set_select('status', 'Tersedia', $kamar['status'] == 'Tersedia') ?>>Tersedia</option>
                        <option value="Dalam Perbaikan" <?= set_select('status', 'Dalam Perbaikan', $kamar['status'] == 'Dalam Perbaikan') ?>>Dalam Perbaikan</option>
                        <option value="Tidak Tersedia" <?= set_select('status', 'Tidak Tersedia', $kamar['status'] == 'Tidak Tersedia') ?>>Tidak Tersedia</option>
                    </select>
                </div>

                <div class="sm:col-span-6">
                    <label class="block text-sm font-medium text-gray-700">Fasilitas Kamar</label>
                    <div class="mt-2 grid grid-cols-2 gap-4 sm:grid-cols-3">
                        <?php 
                        $fasilitas = explode(',', $kamar['fasilitas']);
                        $fasilitas_options = [
                            'Kasur' => 'bed',
                            'Lemari' => 'wardrobe',
                            'Kipas Angin' => 'fan',
                            'Meja Belajar' => 'table',
                            'Kursi' => 'chair',
                            'Lampu' => 'lamp'
                        ];
                        ?>
                        
                        <?php foreach ($fasilitas_options as $value => $id): ?>
                        <div class="flex items-center">
                            <input id="<?= $id ?>" name="fasilitas[]" type="checkbox" value="<?= $value ?>"
                                class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded"
                                <?= in_array($value, $fasilitas) ? 'checked' : '' ?>>
                            <label for="<?= $id ?>" class="ml-2 block text-sm text-gray-700"><?= $value ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="sm:col-span-6">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan Tambahan</label>
                    <textarea id="keterangan" name="keterangan" rows="3"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"><?= set_value('keterangan', $kamar['keterangan']) ?></textarea>
                </div>
            </div>
        </div>

        <div class="px-6 py-3 bg-gray-50 text-right">
            <button type="submit"
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Simpan Perubahan
            </button>
        </div>
    <?= form_close() ?>
</div>

<!-- Statistik Kamar Card -->
<div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-3">
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-primary/10 p-3 rounded-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Penghuni Saat Ini</dt>
                        <dd class="flex items-baseline">
                            <div class="text-2xl font-semibold text-gray-900"><?= $kamar['jumlah_penghuni'] ?></div>
                            <div class="ml-2 flex items-baseline text-sm font-semibold text-green-600">
                                dari <?= $kamar['kapasitas'] ?> kapasitas
                            </div>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 p-3 rounded-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Status Kamar</dt>
                        <dd class="flex items-baseline">
                            <div class="text-2xl font-semibold text-gray-900">
                                <?php 
                                $status_class = '';
                                if ($kamar['status'] == 'Tersedia') $status_class = 'text-green-600';
                                elseif ($kamar['status'] == 'Dalam Perbaikan') $status_class = 'text-yellow-600';
                                else $status_class = 'text-red-600';
                                ?>
                                <span class="<?= $status_class ?>"><?= $kamar['status'] ?></span>
                            </div>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-purple-100 p-3 rounded-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Terakhir Diupdate</dt>
                        <dd class="text-2xl font-semibold text-gray-900">
                            <?= date('d M Y', strtotime($kamar['updated_at'])) ?>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>