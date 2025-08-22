<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Detail Pendaftaran</h1>
        <p class="mt-2 text-sm text-gray-600">Informasi lengkap pendaftaran santri</p>
    </div>
    <div class="mt-4 md:mt-0 flex space-x-3">
        <a href="<?= base_url('pendaftaran') ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>
        <a href="<?= base_url('pendaftaran/edit/' . $pendaftaran['id']) ?>" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            Edit
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
        <div class="flex flex-col md:flex-row md:items-center">
            <div class="flex-shrink-0">
                <img class="h-20 w-20 rounded-full object-cover border-4 border-white shadow" src="<?= base_url('uploads/pendaftaran/foto/' . $pendaftaran['foto']) ?>" alt="<?= $pendaftaran['nama'] ?>" onerror="this.src='<?= base_url('assets/img/default-avatar.png') ?>'">
            </div>
            <div class="mt-4 md:mt-0 md:ml-6">
                <h2 class="text-2xl font-bold text-gray-900"><?= $pendaftaran['nama'] ?></h2>
                <p class="text-sm text-gray-600">No. Pendaftaran: #PMB-<?= date('Y', strtotime($pendaftaran['created_at'])) ?>-<?= str_pad($pendaftaran['id'], 4, '0', STR_PAD_LEFT) ?></p>
                <div class="mt-2">
                    <?php
                    $status_class = [
                        'Baru' => 'bg-blue-100 text-blue-800',
                        'Proses Tes' => 'bg-yellow-100 text-yellow-800',
                        'Diterima' => 'bg-green-100 text-green-800',
                        'Ditolak' => 'bg-red-100 text-red-800'
                    ];
                    ?>
                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full <?= $status_class[$pendaftaran['status']] ?? 'bg-gray-100 text-gray-800' ?>">
                        <?= $pendaftaran['status'] ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="divide-y divide-gray-200">
        <div class="px-6 py-4">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Data Pribadi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">NIK</p>
                    <p class="text-sm font-medium text-gray-900"><?= $pendaftaran['nik'] ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Tempat, Tanggal Lahir</p>
                    <p class="text-sm font-medium text-gray-900"><?= $pendaftaran['tempat_lahir'] ?>, <?= date('d F Y', strtotime($pendaftaran['tanggal_lahir'])) ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Jenis Kelamin</p>
                    <p class="text-sm font-medium text-gray-900"><?= $pendaftaran['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Tanggal Daftar</p>
                    <p class="text-sm font-medium text-gray-900"><?= date('d F Y H:i', strtotime($pendaftaran['created_at'])) ?></p>
                </div>
            </div>
        </div>

        <div class="px-6 py-4">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Data Orang Tua</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Nama Ayah</p>
                    <p class="text-sm font-medium text-gray-900"><?= $pendaftaran['nama_ayah'] ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Pekerjaan Ayah</p>
                    <p class="text-sm font-medium text-gray-900"><?= $pendaftaran['pekerjaan_ayah'] ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Nama Ibu</p>
                    <p class="text-sm font-medium text-gray-900"><?= $pendaftaran['nama_ibu'] ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Pekerjaan Ibu</p>
                    <p class="text-sm font-medium text-gray-900"><?= $pendaftaran['pekerjaan_ibu'] ?></p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500">Alamat</p>
                    <p class="text-sm font-medium text-gray-900"><?= $pendaftaran['alamat'] ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">No. HP Orang Tua</p>
                    <p class="text-sm font-medium text-gray-900"><?= $pendaftaran['no_hp_orang_tua'] ?></p>
                </div>
            </div>
        </div>

        <div class="px-6 py-4">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Data Pendidikan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Program</p>
                    <p class="text-sm font-medium text-gray-900"><?= $pendaftaran['nama_program'] ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Pendidikan Terakhir</p>
                    <p class="text-sm font-medium text-gray-900"><?= $pendaftaran['pendidikan_terakhir'] ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Asal Sekolah</p>
                    <p class="text-sm font-medium text-gray-900"><?= $pendaftaran['asal_sekolah'] ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Tahun Lulus</p>
                    <p class="text-sm font-medium text-gray-900"><?= $pendaftaran['tahun_lulus'] ?></p>
                </div>
            </div>
        </div>

        <div class="px-6 py-4">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Dokumen Pendukung</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Kartu Keluarga</p>
                    <?php if ($pendaftaran['kartu_keluarga']): ?>
                        <a href="<?= base_url('uploads/pendaftaran/kartu_keluarga/' . $pendaftaran['kartu_keluarga']) ?>" target="_blank" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                            </svg>
                            Download KK
                        </a>
                    <?php else: ?>
                        <p class="text-sm text-gray-500">Tidak tersedia</p>
                    <?php endif; ?>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Akta Kelahiran</p>
                    <?php if ($pendaftaran['akta_kelahiran']): ?>
                        <a href="<?= base_url('uploads/pendaftaran/akta_kelahiran/' . $pendaftaran['akta_kelahiran']) ?>" target="_blank" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                            </svg>
                            Download Akta
                        </a>
                    <?php else: ?>
                        <p class="text-sm text-gray-500">Tidak tersedia</p>
                    <?php endif; ?>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Ijazah Terakhir</p>
                    <?php if ($pendaftaran['ijazah_terakhir']): ?>
                        <a href="<?= base_url('uploads/pendaftaran/ijazah_terakhir/' . $pendaftaran['ijazah_terakhir']) ?>" target="_blank" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                            </svg>
                            Download Ijazah
                        </a>
                    <?php else: ?>
                        <p class="text-sm text-gray-500">Tidak tersedia</p>
                    <?php endif; ?>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Foto 3x4</p>
                    <?php if ($pendaftaran['foto_3x4']): ?>
                        <a href="<?= base_url('uploads/pendaftaran/foto_3x4/' . $pendaftaran['foto_3x4']) ?>" target="_blank" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                            </svg>
                            Download Foto
                        </a>
                    <?php else: ?>
                        <p class="text-sm text-gray-500">Tidak tersedia</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>