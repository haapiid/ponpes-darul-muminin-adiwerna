<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Detail Data Santri</h1>
        <p class="mt-1 text-sm text-gray-500">Informasi lengkap tentang santri</p>
    </div>
    <div class="mt-4 md:mt-0 flex space-x-3">
        <?php if (isset($this->session->userdata['user']['role']) && $this->session->userdata['user']['role'] === 'Administrator'): ?>
            <a href="<?= base_url('santri/edit/' . $santri['id']) ?>" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-accent hover:bg-accent/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent">
                <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit Data
            </a>
        <?php endif; ?>
        <a href="<?= base_url('santri') ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>
    </div>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="px-4 py-5 sm:px-6 bg-gradient-to-r from-primary to-secondary">
        <div class="flex flex-col sm:flex-row sm:items-center">
            <div class="flex-shrink-0">
                <img class="h-16 w-16 rounded-full object-cover border-4 border-white"
                    src="<?= $santri['foto'] ? base_url('uploads/santri/' . $santri['foto']) : 'https://randomuser.me/api/portraits/men/1.jpg' ?>"
                    alt="Foto Santri">
            </div>
            <div class="mt-4 sm:mt-0 sm:ml-6">
                <h3 class="text-lg font-medium text-white"><?= $santri['nama'] ?></h3>
                <p class="text-sm text-white/90">NIS: <?= $santri['nis'] ?></p>
                <div class="mt-1">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $santri['status'] == 'Aktif' ? 'bg-green-100 text-green-800' : ($santri['status'] == 'Cuti' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') ?>">
                        <?= $santri['status'] ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
        <dl class="sm:divide-y sm:divide-gray-200">
            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Data Pribadi</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="font-medium">NIK</p>
                            <p><?= $santri['nis'] ?: '-' ?></p>
                        </div>
                        <div>
                            <p class="font-medium">Tempat, Tanggal Lahir</p>
                            <p><?= $santri['tempat_lahir'] ? $santri['tempat_lahir'] . ', ' . date('d F Y', strtotime($santri['tanggal_lahir'])) : '-' ?></p>
                        </div>
                        <div>
                            <p class="font-medium">Jenis Kelamin</p>
                            <p><?= $santri['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></p>
                        </div>
                        <div>
                            <p class="font-medium">Tanggal Masuk</p>
                            <p><?= date('d F Y', strtotime($santri['created_at'])) ?></p>
                        </div>
                    </div>
                </dd>
            </div>

            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Data Orang Tua</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="font-medium">Nama Ayah</p>
                            <p><?= $santri['nama_ayah'] ?: '-' ?></p>
                        </div>
                        <div>
                            <p class="font-medium">Pekerjaan Ayah</p>
                            <p><?= $santri['pekerjaan_ayah'] ?: '-' ?></p>
                        </div>
                        <div>
                            <p class="font-medium">Nama Ibu</p>
                            <p><?= $santri['nama_ibu'] ?: '-' ?></p>
                        </div>
                        <div>
                            <p class="font-medium">Pekerjaan Ibu</p>
                            <p><?= $santri['pekerjaan_ibu'] ?: '-' ?></p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="font-medium">Alamat</p>
                            <p><?= $santri['alamat'] ?: '-' ?></p>
                        </div>
                        <div>
                            <p class="font-medium">No. HP Orang Tua</p>
                            <p><?= $santri['no_hp_orang_tua'] ?: '-' ?></p>
                        </div>
                    </div>
                </dd>
            </div>

            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Data Pendidikan</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="font-medium">Program</p>
                            <p><?= $santri['nama'] ?: '-' ?></p>
                        </div>
                        <div>
                            <p class="font-medium">Kelas/Tingkat</p>
                            <p><?= $santri['kelas'] ?: '-' ?></p>
                        </div>
                        <div>
                            <p class="font-medium">Pendidikan Terakhir</p>
                            <p><?= get_pendidikan_label($santri['pendidikan_terakhir']) ?></p>
                        </div>
                        <div>
                            <p class="font-medium">Asal Sekolah</p>
                            <p><?= $santri['asal_sekolah'] ?: '-' ?></p>
                        </div>
                        <div>
                            <p class="font-medium">Tahun Lulus</p>
                            <p><?= $santri['tahun_lulus'] ?: '-' ?></p>
                        </div>
                    </div>
                </dd>
            </div>

            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Data Asrama</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="font-medium">Asrama</p>
                            <p><?= $santri['asrama_nama'] ?: '-' ?></p>
                        </div>
                        <div>
                            <p class="font-medium">Kamar</p>
                            <p><?= $santri['kamar_nomor'] ? 'Kamar ' . $santri['kamar_nomor'] : '-' ?></p>
                        </div>
                    </div>
                </dd>
            </div>

            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Dokumen Pendukung</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="font-medium">Kartu Keluarga</p>
                            <?= document_link($santri['kartu_keluarga']) ?>
                        </div>
                        <div>
                            <p class="font-medium">Akta Kelahiran</p>
                            <?= document_link($santri['akta_kelahiran']) ?>
                        </div>
                        <div>
                            <p class="font-medium">Ijazah Terakhir</p>
                            <?= document_link($santri['ijazah_terakhir']) ?>
                        </div>
                        <div>
                            <p class="font-medium">Foto 3x4</p>
                            <?= document_link($santri['foto_3x4']) ?>
                        </div>
                    </div>
                </dd>
            </div>
        </dl>
    </div>
</div>

<div class="mt-8 bg-white shadow rounded-lg overflow-hidden">
    <div class="px-4 py-5 sm:px-6 bg-gradient-to-r from-primary to-secondary">
        <h3 class="text-lg font-medium text-white">Riwayat Kamar</h3>
    </div>
    <div class="px-4 py-5 sm:p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asrama</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kamar</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Masuk</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Keluar</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php
                    $riwayat = $this->Santri_model->get_riwayat_kamar($santri['id']);
                    foreach ($riwayat as $r):
                    ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $r['asrama_nama'] ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $r['kamar_nomor'] ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= date('d M Y', strtotime($r['tanggal_masuk'])) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?= $r['tanggal_keluar'] ? date('d M Y', strtotime($r['tanggal_keluar'])) : 'Masih Menghuni' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>