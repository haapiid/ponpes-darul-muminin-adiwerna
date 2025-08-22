<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Data Santri Saya</h1>
        <p class="mt-2 text-sm text-gray-600">Cari santri berdasarkan NIS, tanggal lahir, dan nama ibu kandung</p>
    </div>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-green-700">
                    <?= $this->session->flashdata('success') ?>
                </p>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-red-700">
                    <?= $this->session->flashdata('error') ?>
                </p>
            </div>
        </div>
    </div>
<?php endif; ?>

<form action="<?= base_url('santri') ?>" method="post" class="mb-6 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label for="nis" class="block text-sm font-medium text-gray-700 mb-1">NIS Santri</label>
            <input type="text" name="nis" id="nis" placeholder="NIS Santri" class="border rounded-lg p-2 w-full" value="<?= set_value('nis', $this->input->post('nis')) ?>" required>
        </div>
        <div>
            <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir" placeholder="Tanggal Lahir" class="border rounded-lg p-2 w-full" value="<?= set_value('tanggal_lahir', $this->input->post('tanggal_lahir')) ?>" required>
        </div>
        <div>
            <label for="nama_ibu" class="block text-sm font-medium text-gray-700 mb-1">Nama Ibu Kandung</label>
            <input type="text" name="nama_ibu" id="nama_ibu" placeholder="Nama Ibu Kandung" class="border rounded-lg p-2 w-full" value="<?= set_value('nama_ibu', $this->input->post('nama_ibu')) ?>" required>
        </div>
    </div>
    <div class="mt-4 text-right">
        <button type="submit" class="bg-blue-600 text-white rounded-lg px-4 py-2 hover:bg-blue-700 transition">Cari Santri</button>
    </div>
</form>

<?php if (!empty($santri_detail)): ?>
    <!-- Detail Santri Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Detail Data Santri</h1>
            <p class="mt-1 text-sm text-gray-500">Informasi lengkap tentang santri</p>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-4 py-5 sm:px-6 bg-gradient-to-r from-primary to-secondary">
            <div class="flex flex-col sm:flex-row sm:items-center">
                <div class="flex-shrink-0">
                    <img class="h-16 w-16 rounded-full object-cover border-4 border-white"
                        src="<?= $santri_detail['foto'] ? base_url('uploads/santri/' . $santri_detail['foto']) : 'https://randomuser.me/api/portraits/men/1.jpg' ?>"
                        alt="Foto Santri">
                </div>
                <div class="mt-4 sm:mt-0 sm:ml-6">
                    <h3 class="text-lg font-medium text-white"><?= $santri_detail['nama'] ?></h3>
                    <p class="text-sm text-white/90">NIS: <?= $santri_detail['nis'] ?></p>
                    <div class="mt-1">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $santri_detail['status'] == 'Aktif' ? 'bg-green-100 text-green-800' : ($santri_detail['status'] == 'Cuti' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') ?>">
                            <?= $santri_detail['status'] ?>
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
                                <p><?= $santri_detail['nis'] ?: '-' ?></p>
                            </div>
                            <div>
                                <p class="font-medium">Tempat, Tanggal Lahir</p>
                                <p><?= $santri_detail['tempat_lahir'] ? $santri_detail['tempat_lahir'] . ', ' . date('d F Y', strtotime($santri_detail['tanggal_lahir'])) : '-' ?></p>
                            </div>
                            <div>
                                <p class="font-medium">Jenis Kelamin</p>
                                <p><?= $santri_detail['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></p>
                            </div>
                            <div>
                                <p class="font-medium">Tanggal Masuk</p>
                                <p><?= date('d F Y', strtotime($santri_detail['created_at'])) ?></p>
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
                                <p><?= $santri_detail['nama_ayah'] ?: '-' ?></p>
                            </div>
                            <div>
                                <p class="font-medium">Pekerjaan Ayah</p>
                                <p><?= $santri_detail['pekerjaan_ayah'] ?: '-' ?></p>
                            </div>
                            <div>
                                <p class="font-medium">Nama Ibu</p>
                                <p><?= $santri_detail['nama_ibu'] ?: '-' ?></p>
                            </div>
                            <div>
                                <p class="font-medium">Pekerjaan Ibu</p>
                                <p><?= $santri_detail['pekerjaan_ibu'] ?: '-' ?></p>
                            </div>
                            <div class="md:col-span-2">
                                <p class="font-medium">Alamat</p>
                                <p><?= $santri_detail['alamat'] ?: '-' ?></p>
                            </div>
                            <div>
                                <p class="font-medium">No. HP Orang Tua</p>
                                <p><?= $santri_detail['no_hp_orang_tua'] ?: '-' ?></p>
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
                                <p><?= $santri_detail['program_nama'] ?: '-' ?></p>
                            </div>
                            <div>
                                <p class="font-medium">Kelas/Tingkat</p>
                                <p><?= $santri_detail['kelas'] ?: '-' ?></p>
                            </div>
                            <div>
                                <p class="font-medium">Pendidikan Terakhir</p>
                                <p><?= get_pendidikan_label($santri_detail['pendidikan_terakhir']) ?></p>
                            </div>
                            <div>
                                <p class="font-medium">Asal Sekolah</p>
                                <p><?= $santri_detail['asal_sekolah'] ?: '-' ?></p>
                            </div>
                            <div>
                                <p class="font-medium">Tahun Lulus</p>
                                <p><?= $santri_detail['tahun_lulus'] ?: '-' ?></p>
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
                                <p><?= $santri_detail['asrama_nama'] ?: '-' ?></p>
                            </div>
                            <div>
                                <p class="font-medium">Kamar</p>
                                <p><?= $santri_detail['kamar_nomor'] ? 'Kamar ' . $santri_detail['kamar_nomor'] : '-' ?></p>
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
                        $riwayat = $this->Santri_model->get_riwayat_kamar($santri_detail['id']);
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

    <div class="mt-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Progress Hafalan</h1>
                <p class="mt-1 text-sm text-gray-500">Perkembangan hafalan Al-Qur'an santri</p>
            </div>
        </div>

        <div class="card mb-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Progress Hafalan Santri</h3>
            </div>

            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <img class="h-12 w-12 rounded-full object-cover" src="<?= $santri_detail['foto'] ? base_url('uploads/santri/' . $santri_detail['foto']) : 'https://randomuser.me/api/portraits/men/1.jpg' ?>" alt="Foto Santri">
                    <div class="ml-4">
                        <h4 class="text-lg font-medium text-gray-900"><?= $santri_detail['nama'] ?></h4>
                        <p class="text-sm text-gray-500">NIS: <?= $santri_detail['nis'] ?> | Kelas: <?= $santri_detail['kelas'] ?></p>
                    </div>
                </div>
            </div>

            <?php if (!empty($progress_hafalan)): ?>
                <div class="bg-gray-50 rounded-lg p-4 h-64 mb-6">
                    <canvas id="progressChart"></canvas>
                </div>

                <div class="card">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Detail Hafalan</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Juz</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Surat</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Terakhir Disetor</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($progress_hafalan as $h): ?>
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900"><?= $h['juz'] ?></td>
                                        <td class="px-6 py-4 text-sm text-gray-500"><?= $h['surat'] ?> <?= $h['ayat'] ? '(Ayat ' . $h['ayat'] . ')' : '' ?></td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 rounded-full text-xs <?= $h['jenis_setoran'] == 'Ujian' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' ?>">
                                                <?= $h['jenis_setoran'] == 'Ujian' ? 'Tuntas' : 'Proses' ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500"><?= date('d M Y', strtotime($h['tanggal_setoran'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const canvas = document.getElementById('progressChart');
                        if (!canvas) return;

                        const ctx = canvas.getContext('2d');
                        const progressData = <?= json_encode($progress_hafalan) ?>;

                        const labels = Array.from({ length: 30 }, (_, i) => 'Juz ' + (i + 1));
                        const data = Array(30).fill(0);

                        progressData.forEach(item => {
                            data[item.juz - 1] = item.jenis_setoran === 'Ujian' ? 100 : 50;
                        });

                        new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels,
                                datasets: [{
                                    label: 'Progress Hafalan',
                                    data,
                                    backgroundColor: (ctx) => {
                                        const v = ctx.dataset.data[ctx.dataIndex];
                                        return v === 100 ? 'rgba(16, 185, 129, 0.7)' : v === 50 ? 'rgba(245, 158, 11, 0.7)' : 'rgba(229, 231, 235, 0.7)';
                                    },
                                    borderColor: (ctx) => {
                                        const v = ctx.dataset.data[ctx.dataIndex];
                                        return v === 100 ? 'rgba(16, 185, 129, 1)' : v === 50 ? 'rgba(245, 158, 11, 1)' : 'rgba(209, 213, 219, 1)';
                                    },
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        max: 100,
                                        ticks: {
                                            callback: val => val + '%'
                                        }
                                    }
                                },
                                plugins: {
                                    legend: {
                                        display: false
                                    },
                                    tooltip: {
                                        callbacks: {
                                            label: (ctx) => {
                                                const v = ctx.raw;
                                                const juz = ctx.label;
                                                return `${juz}: ${v === 100 ? 'Tuntas' : v === 50 ? 'Dalam Proses' : 'Belum Dimulai'}`;
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    });
                </script>
            <?php else: ?>
                <div class="text-center py-12">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada data progress hafalan</h3>
                    <p class="mt-1 text-sm text-gray-500">Santri ini belum memiliki catatan hafalan</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Rapor Hafalan</h1>
                <p class="mt-1 text-sm text-gray-500">Evaluasi perkembangan hafalan santri</p>
            </div>
        </div>

        <div class="card hover:shadow-lg transition-shadow duration-300">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                <h3 class="text-lg font-medium text-gray-900">Rapor Hafalan</h3>
                <form method="post" action="<?= base_url('santri') ?>" class="mt-2 md:mt-0 flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-3">
                    <input type="hidden" name="nis" value="<?= $this->input->post('nis') ?>">
                    <input type="hidden" name="tanggal_lahir" value="<?= $this->input->post('tanggal_lahir') ?>">
                    <input type="hidden" name="nama_ibu" value="<?= $this->input->post('nama_ibu') ?>">
                    <select name="semester" class="block w-full md:w-48 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <?php foreach ($semester_list as $sem): ?>
                            <option value="<?= $sem['id'] ?>" <?= isset($semester) && $semester == $sem['id'] ? 'selected' : '' ?>>
                                <?= $sem['nama'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        Tampilkan
                    </button>
                </form>
            </div>

            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <img class="h-12 w-12 rounded-full object-cover" src="<?= $santri_detail['foto'] ? base_url('uploads/santri/' . $santri_detail['foto']) : 'https://randomuser.me/api/portraits/men/1.jpg' ?>" alt="Foto Santri">
                    <div class="ml-4">
                        <h4 class="text-lg font-medium text-gray-900"><?= $santri_detail['nama'] ?></h4>
                        <p class="text-sm text-gray-500">NIS: <?= $santri_detail['nis'] ?> | Kelas: <?= $santri_detail['kelas'] ?> | Semester: <?= $semester ?? '-' ?></p>
                    </div>
                </div>
            </div>

            <?php if (!empty($rapor_hafalan)): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Juz</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kualitas Hafalan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelancaran</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tajwid</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Akhir</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($rapor_hafalan as $nilai): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= $nilai['juz'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= $nilai['kualitas'] ? get_nilai_huruf($nilai['kualitas']) : '-' ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= $nilai['kelancaran'] ? get_nilai_huruf($nilai['kelancaran']) : '-' ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= $nilai['tajwid'] ? get_nilai_huruf($nilai['tajwid']) : '-' ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php
                                        $nilai_akhir = ($nilai['kualitas'] + $nilai['kelancaran'] + $nilai['tajwid']) / 3;
                                        $nilai_huruf = get_nilai_huruf($nilai_akhir);
                                        $bg_color = '';
                                        if ($nilai_huruf == 'A') $bg_color = 'bg-green-100 text-green-800';
                                        elseif ($nilai_huruf == 'B') $bg_color = 'bg-blue-100 text-blue-800';
                                        else $bg_color = 'bg-yellow-100 text-yellow-800';
                                        ?>
                                        <span class="px-2 py-1 <?= $bg_color ?> rounded-full text-xs"><?= $nilai_huruf ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (!empty($catatan_hafalan)): ?>
                    <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                        <h4 class="text-md font-medium text-gray-900 mb-2">Catatan Ustadz/ah:</h4>
                        <p class="text-sm text-gray-600"><?= $catatan_hafalan['catatan'] ?></p>
                    </div>
                <?php endif; ?>

                <div class="mt-6 flex justify-end">
                    <button onclick="window.print()" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Cetak Rapor
                    </button>
                </div>
            <?php else: ?>
                <div class="text-center py-12">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada data rapor</h3>
                    <p class="mt-1 text-sm text-gray-500">Santri ini belum memiliki rapor hafalan</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php
function get_nilai_huruf($nilai)
{
    if ($nilai >= 85) return 'A';
    if ($nilai >= 75) return 'B';
    if ($nilai >= 65) return 'C';
    return 'D';
}
?>