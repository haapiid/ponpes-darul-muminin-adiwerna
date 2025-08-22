<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Detail Program</h1>
        <p class="mt-2 text-sm text-gray-600">Informasi rinci tentang <?= $program['nama'] ?></p>
    </div>
    <div class="mt-4 md:mt-0">
        <button onclick="history.back()" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back
        </button>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="bg-gradient-to-r from-blue-600 to-blue-500 px-6 py-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-white"><?= $program['nama'] ?></h2>
                <p class="text-blue-100 mt-1"><?= $program['jenis_program'] ?> Program</p>
            </div>
            <div class="mt-4 md:mt-0">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?= $program['status'] == 'Aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                    <?= $program['status'] ?>
                </span>
            </div>
        </div>
    </div>

    <div class="px-6 py-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b border-gray-200">Informasi Dasar</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Kode Program</p>
                        <p class="text-sm font-medium text-gray-900"><?= $program['kode_program'] ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Jenis Program</p>
                        <p class="text-sm font-medium text-gray-900"><?= $program['jenis_program'] ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Tahun Ajaran</p>
                        <p class="text-sm font-medium text-gray-900"><?= $program['tahun_ajaran'] ?></p>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b border-gray-200">Biaya Program</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Biaya Daftar Ulang</p>
                        <p class="text-sm font-medium text-gray-900">Rp <?= number_format($program['biaya_pendaftaran'], 0, ',', '.') ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">SPP</p>
                        <p class="text-sm font-medium text-gray-900">Rp <?= number_format($program['spp_bulanan'], 0, ',', '.') ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Biaya Lainnya</p>
                        <p class="text-sm font-medium text-gray-900">Rp <?= number_format($program['biaya_lainnya'], 0, ',', '.') ?></p>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2">
                <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b border-gray-200">Deskripsi</h3>
                <p class="text-sm text-gray-700"><?= $program['deskripsi'] ?: 'No description provided' ?></p>
            </div>
        </div>
    </div>

    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-end">
        <div class="flex space-x-3">
            <a href="<?= base_url('program/edit/'.$program['id']) ?>" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-gradient-to-r from-yellow-600 to-yellow-500 hover:from-yellow-700 hover:to-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit Program
            </a>
            <a href="<?= base_url('program') ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                Kembali
            </a>
        </div>
    </div>
</div>