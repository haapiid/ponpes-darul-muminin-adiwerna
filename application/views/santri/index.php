<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Manajemen Santri</h1>
        <p class="mt-1 text-sm text-gray-500">Kelola data santri Ponpes Darul Mu'min</p>
    </div>
    <div class="mt-4 md:mt-0 flex space-x-3">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <?php $stats = $this->Santri_model->get_stats(); ?>
    <div class="card">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-primary/10 text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-gray-500">Total Santri</h3>
                <p class="text-2xl font-semibold text-gray-900"><?= number_format($stats['total']) ?></p>
                <p class="text-xs text-green-500 mt-1">+5.2% dari tahun lalu</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-accent/10 text-accent">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-gray-500">Santri Putra</h3>
                <p class="text-2xl font-semibold text-gray-900"><?= number_format($stats['putra']) ?></p>
                <p class="text-xs text-gray-500 mt-1">
                    <?= $stats['total'] > 0 ? round(($stats['putra'] / $stats['total']) * 100, 1) : 0 ?>% dari total
                </p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-secondary/10 text-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-gray-500">Santri Putri</h3>
                <p class="text-2xl font-semibold text-gray-900"><?= number_format($stats['putri']) ?></p>
                <p class="text-xs text-gray-500 mt-1">
                    <?= $stats['total'] > 0 ? round(($stats['putri'] / $stats['total']) * 100, 1) : 0 ?>% dari total
                </p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-lightblue/10 text-lightblue">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-gray-500">Asrama Penuh</h3>
                <p class="text-2xl font-semibold text-gray-900"><?= $stats['asrama_capacity'] ?></p>
                <p class="text-xs text-yellow-500 mt-1">Kapasitas tersisa 13%</p>
            </div>
        </div>
    </div>
</div>

<form method="get" class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div class="w-full md:w-64">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input type="text" name="keyword" value="<?= html_escape($keyword) ?>"
                class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-400 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"
                placeholder="Cari santri...">
        </div>
    </div>
    <div class="flex items-center space-x-3">
        <select name="asrama"
            class="block w-full md:w-48 pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-primary focus:border-primary rounded-md sm:text-sm">
            <option value="">Semua Asrama</option>
            <?php foreach ($asrama_list as $a): ?>
                <option value="<?= $a['id'] ?>" <?= $asrama_filter == $a['id'] ? 'selected' : '' ?>>
                    <?= $a['nama'] ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition">
            Filter
        </button>
    </div>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        NIS
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Nama Santri
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Program/Kelas
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Asrama
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Status
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($santri as $s): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <?= $s['nis'] ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <img class="h-10 w-10 rounded-full"
                                        src="<?= $s['foto'] ? base_url('uploads/santri/' . $s['foto']) : 'https://randomuser.me/api/portraits/men/1.jpg' ?>"
                                        alt="">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900"><?= $s['nama'] ?></div>
                                    <div class="text-sm text-gray-500"><?= $s['tempat_lahir'] ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900"><?= $s['nama'] ?></div>
                            <div class="text-sm text-gray-500"><?= $s['kelas'] ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?= $s['nama'] ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php
                            $status_class = '';
                            if ($s['status'] == 'Aktif')
                                $status_class = 'bg-green-100 text-green-800';
                            elseif ($s['status'] == 'Cuti')
                                $status_class = 'bg-yellow-100 text-yellow-800';
                            else
                                $status_class = 'bg-red-100 text-red-800';
                            ?>
                            <span
                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $status_class ?>">
                                <?= $s['status'] ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex justify-end space-x-3">
                                <a href="<?= base_url('santri/lihat/' . $s['id']) ?>"
                                    class="text-primary hover:text-secondary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                <?php if (isset($this->session->userdata['user']['role']) && $this->session->userdata['user']['role'] === 'Administrator'): ?>
                                    <a href="<?= base_url('santri/edit/' . $s['id']) ?>"
                                        class="text-accent hover:text-accent/80">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-end p-6">
        <?= $pagination ?>
    </div>
</div>