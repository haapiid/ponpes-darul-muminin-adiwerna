<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Edit Data Penghuni</h1>
        <p class="mt-1 text-sm text-gray-500">Perbarui informasi santri penghuni asrama</p>
    </div>
    <div class="mt-4 md:mt-0">
        <a onclick="history.back()" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Detail
        </a>
    </div>
</div>

<div class="card">
    <?= form_open_multipart('asrama/edit_penghuni/'.$santri['id']) ?>
        <div class="px-6 py-4 space-y-6">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-6">
                <div class="sm:col-span-6">
                    <label class="block text-sm font-medium text-gray-700">Foto Profil</label>
                    <div class="mt-2 flex items-center">
                        <div class="relative">
                            <img class="h-24 w-24 rounded-full object-cover" 
                                 src="<?= $santri['foto'] ? base_url('uploads/santri/'.$santri['foto']) : 'https://randomuser.me/api/portraits/men/1.jpg' ?>" 
                                 alt="Foto Santri">
                            <div class="absolute inset-0 rounded-full flex items-center justify-center bg-black bg-opacity-50 opacity-0 hover:opacity-100 transition-opacity">
                                <span class="text-white text-xs font-medium">Ganti Foto</span>
                            </div>
                        </div>
                        <div class="ml-4 flex items-center">
                            <input type="file" name="foto" id="foto" class="hidden">
                            <button type="button" onclick="document.getElementById('foto').click()"
                                class="ml-5 bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                Pilih Gambar
                            </button>
                            <p class="ml-3 text-xs text-gray-500">JPG, PNG max 2MB</p>
                        </div>
                    </div>
                </div>

                <div class="sm:col-span-3">
                    <label for="nama" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" value="<?= set_value('nama', $santri['nama']) ?>"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                    <?= form_error('nama', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
                </div>

                <div class="sm:col-span-3">
                    <label for="nis" class="block text-sm font-medium text-gray-700">NIS</label>
                    <input type="text" name="nis" id="nis" value="<?= set_value('nis', $santri['nis']) ?>"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                    <?= form_error('nis', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
                </div>

                <div class="sm:col-span-3">
                    <label for="asrama_id" class="block text-sm font-medium text-gray-700">Asrama</label>
                    <select id="asrama_id" name="asrama_id" onchange="getKamarByAsrama(this.value)"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <option value="">Pilih Asrama</option>
                        <?php foreach ($asrama_list as $asrama): ?>
                        <option value="<?= $asrama['id'] ?>" <?= set_select('asrama_id', $asrama['id'], $asrama['id'] == $santri['id']) ?>>
                            <?= $asrama['nama'] ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label for="kamar_id" class="block text-sm font-medium text-gray-700">Kamar</label>
                    <select id="kamar_id" name="kamar_id"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <option value="">Pilih Kamar</option>
                        <?php foreach ($kamar_list as $kamar): ?>
                        <option value="<?= $kamar['id'] ?>" <?= set_select('kamar_id', $kamar['id'], $kamar['id'] == $santri['kamar_id']) ?>>
                            Kamar <?= $kamar['nomor'] ?> (Kapasitas: <?= $kamar['kapasitas'] ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select id="status" name="status"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <option value="Aktif" <?= set_select('status', 'Aktif', $santri['status'] == 'Aktif') ?>>Aktif</option>
                        <option value="Cuti" <?= set_select('status', 'Cuti', $santri['status'] == 'Cuti') ?>>Cuti</option>
                        <option value="Non-Aktif" <?= set_select('status', 'Non-Aktif', $santri['status'] == 'Non-Aktif') ?>>Non-Aktif</option>
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan</label>
                    <input type="text" name="keterangan" id="keterangan" value="<?= set_value('keterangan', $asrama['keterangan']) ?>"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                </div>
            </div>
        </div>

        <div class="px-6 py-3 bg-gray-50 text-right">
            <button type="submit"
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                </svg>
                Simpan Perubahan
            </button>
        </div>
    <?= form_close() ?>
</div>

<script>
function getKamarByAsrama(asrama_id) {
    if (asrama_id) {
        fetch(`<?= base_url('api/get_kamar_by_asrama/') ?>${asrama_id}`)
            .then(response => response.json())
            .then(data => {
                const kamarSelect = document.getElementById('kamar_id');
                kamarSelect.innerHTML = '<option value="">Pilih Kamar</option>';
                
                data.forEach(kamar => {
                    const option = document.createElement('option');
                    option.value = kamar.id;
                    option.textContent = `Kamar ${kamar.nomor} (Kapasitas: ${kamar.kapasitas})`;
                    kamarSelect.appendChild(option);
                });
            });
    } else {
        document.getElementById('kamar_id').innerHTML = '<option value="">Pilih Kamar</option>';
    }
}
</script>