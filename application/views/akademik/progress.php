<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Progress Hafalan</h1>
        <p class="mt-1 text-sm text-gray-500">Perkembangan hafalan Al-Qur'an santri</p>
    </div>
</div>

<?php
$user = $this->session->userdata('user');
$role = isset($user['role']) ? $user['role'] : null;

$all_tabs = [
    'Dashboard'         => 'akademik',
    'Setoran Hafalan'   => 'akademik/setoran',
    'Progress Santri'   => 'akademik/progress',
    'Rapor Hafalan'     => 'akademik/rapor',
];

switch ($role) {
    case 'Pengajar':
        $tabs = $all_tabs;
        break;
    case 'Administrator':
        unset($all_tabs['Setoran Hafalan']);
        $tabs = $all_tabs;
        break;
    case 'Wali Santri':
        $tabs = [
            'Progress Santri' => 'akademik/progress',
            'Rapor Hafalan'   => 'akademik/rapor',
        ];
        break;
    default:
        $tabs = [];
        break;
}
?>

<div class="border-b border-gray-200 mb-6">
    <nav class="-mb-px flex space-x-8 overflow-x-auto">
        <?php foreach ($tabs as $label => $link):
            $active = current_url() === base_url($link);
        ?>
            <a href="<?= base_url($link) ?>"
                class="<?= $active ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                <?= $label ?>
            </a>
        <?php endforeach; ?>
    </nav>
</div>

<div class="card mb-6 hover:shadow-lg transition-shadow duration-300">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
        <h3 class="text-lg font-medium text-gray-900">Progress Hafalan Santri</h3>
        <form method="get" action="<?= base_url('akademik/progress') ?>" class="mt-2 md:mt-0">
            <select name="santri_id" onchange="this.form.submit()" class="block w-full md:w-64 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                <option value="">Pilih Santri</option>
                <?php foreach ($santri_list as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= isset($santri) && $santri['id'] == $s['id'] ? 'selected' : '' ?>>
                        <?= $s['nama'] ?> (NIS: <?= $s['nis'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <?php if (isset($santri)): ?>
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <img class="h-12 w-12 rounded-full object-cover" src="<?= $santri['foto'] ? base_url('uploads/santri/' . $santri['foto']) : 'https://randomuser.me/api/portraits/men/1.jpg' ?>" alt="Foto Santri">
                <div class="ml-4">
                    <h4 class="text-lg font-medium text-gray-900"><?= $santri['nama'] ?></h4>
                    <p class="text-sm text-gray-500">NIS: <?= $santri['nis'] ?> | Kelas: <?= $santri['kelas'] ?></p>
                </div>
            </div>
        </div>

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
                        <?php if (!empty($detail_hafalan)): ?>
                            <?php foreach ($detail_hafalan as $h): ?>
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
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data hafalan</td>
                            </tr>
                        <?php endif; ?>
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
                const progressData = <?= json_encode($progress) ?>;

                const labels = Array.from({
                    length: 30
                }, (_, i) => 'Juz ' + (i + 1));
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
            <h3 class="mt-2 text-sm font-medium text-gray-900">Pilih santri untuk melihat progress</h3>
            <p class="mt-1 text-sm text-gray-500">Silakan pilih santri dari dropdown di atas</p>
        </div>
    <?php endif; ?>
</div>