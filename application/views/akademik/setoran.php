<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Setoran Hafalan</h1>
        <p class="mt-1 text-sm text-gray-500">Catatan setoran hafalan harian santri</p>
    </div>
</div>

<?php
$user = $this->session->userdata('user');
$role = isset($user['role']) ? $user['role'] : null;
?>

<div class="border-b border-gray-200 mb-6">
    <nav id="tabNavigation" class="-mb-px flex space-x-8 overflow-x-auto">

        <?php if ($role === 'Administrator' || $role === 'Pengajar'): ?>
            <a href="<?= base_url('akademik') ?>" class="border-primary text-primary whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Dashboard
            </a>
        <?php endif; ?>

        <?php if ($role === 'Pengajar'): ?>
            <a href="<?= base_url('akademik/setoran') ?>" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Setoran Hafalan
            </a>
        <?php endif; ?>

        <a href="<?= base_url('akademik/progress') ?>" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
            Progress Santri
        </a>

        <a href="<?= base_url('akademik/rapor') ?>" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
            Rapor Hafalan
        </a>

    </nav>
</div>

<div class="card hover:shadow-lg transition-shadow duration-300">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Form Setoran Hafalan</h3>
    <?= form_open('akademik/simpan_setoran') ?>
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Santri</label>
            <select name="santri_id" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm" required>
                <option value="">Pilih Santri</option>
                <?php foreach ($santri_list as $santri): ?>
                    <option value="<?= $santri['id'] ?>"><?= $santri['nama'] ?> (NIS: <?= $santri['nis'] ?>)</option>
                <?php endforeach; ?>
            </select>
            <?= form_error('santri_id', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Setoran</label>
            <select name="jenis_setoran" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm" required>
                <option value="">Pilih Jenis Setoran</option>
                <option value="Hafalan Baru">Hafalan Baru</option>
                <option value="Murojaah">Muroja'ah</option>
                <option value="Ujian">Ujian</option>
            </select>
            <?= form_error('jenis_setoran', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Juz</label>
                <input type="number" name="juz" min="1" max="30" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm" required>
                <?= form_error('juz', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Surat</label>
                <input type="text" name="surat" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm" required>
                <?= form_error('surat', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ayat</label>
                <input type="text" name="ayat" placeholder="1-10" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hizb</label>
                <input type="text" name="hizb" placeholder="contoh: 1/4, 1/2, 3/4" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Halaman</label>
                <input type="number" name="halaman" min="1" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
            <textarea name="catatan" rows="3" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nilai</label>
            <select name="nilai" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm" required>
                <option value="">Pilih Nilai</option>
                <option value="A">A (Sangat Baik)</option>
                <option value="B">B (Baik)</option>
                <option value="C">C (Cukup)</option>
            </select>
            <?= form_error('nilai', '<p class="text-red-500 text-xs mt-1">', '</p>') ?>
        </div>

        <input type="hidden" name="semester" value="<?= semester_aktif() ?>">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Kualitas</label>
                <select name="nilai_kualitas" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm" required>
                    <option value="">Pilih Nilai</option>
                    <option value="90">A (Sangat Baik)</option>
                    <option value="80">B (Baik)</option>
                    <option value="70">C (Cukup)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Kelancaran</label>
                <select name="nilai_kelancaran" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm" required>
                    <option value="">Pilih Nilai</option>
                    <option value="90">A (Sangat Baik)</option>
                    <option value="80">B (Baik)</option>
                    <option value="70">C (Cukup)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Tajwid</label>
                <select name="nilai_tajwid" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm" required>
                    <option value="">Pilih Nilai</option>
                    <option value="90">A (Sangat Baik)</option>
                    <option value="80">B (Baik)</option>
                    <option value="70">C (Cukup)</option>
                </select>
            </div>
        </div>

        <div class="pt-4">
            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                </svg>
                Simpan Setoran
            </button>
        </div>
    </div>
    <?= form_close() ?>
</div>