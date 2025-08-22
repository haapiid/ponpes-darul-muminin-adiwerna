<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Manajemen Asrama</h1>
        <p class="mt-1 text-sm text-gray-500">Kelola data asrama dan kamar santri</p>
    </div>
    <div class="mt-4 md:mt-0">
        <a href="<?= base_url('asrama/tambah_kamar') ?>"
            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Tambah Kamar
        </a>
        <a href="<?= base_url('asrama/tambah_asrama') ?>"
            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Tambah Asrama
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="card">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-primary/10 text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-gray-500">Total Kamar</h3>
                <p class="text-2xl font-semibold text-gray-900"><?= $stats['total_kamar'] ?></p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-accent/10 text-accent">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-gray-500">Kapasitas Santri</h3>
                <p class="text-2xl font-semibold text-gray-900">
                    <?= $stats['kamar_terisi'] ?>/<?= $stats['total_kapasitas'] ?>
                </p>
                <p class="text-xs text-gray-500 mt-1">
                    <?= $stats['total_kapasitas'] > 0 ? round(($stats['kamar_terisi'] / $stats['total_kapasitas']) * 100, 1) : 0 ?>%
                    terisi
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
                        d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-gray-500">Kamar Kosong</h3>
                <p class="text-2xl font-semibold text-gray-900"><?= $stats['kamar_kosong'] ?></p>
                <p class="text-xs text-yellow-500 mt-1">Segera diisi</p>
            </div>
        </div>
    </div>
</div>

<div class="border-b border-gray-200 mb-6">
    <nav id="navigationTab" class="-mb-px flex space-x-8">
        <a href="#" data-tab="daftar-kamar"
            class="border-primary text-primary whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
            Daftar Kamar
        </a>
        <a href="#" data-tab="penghuni-asrama"
            class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
            Penghuni Asrama
        </a>
    </nav>
</div>

<div id="tab-contents">
    <div id="daftar-kamar" class="tab-content">
        <div class="card overflow-hidden">
            <div
                class="flex flex-col md:flex-row md:items-center md:justify-between px-6 py-4 border-b border-gray-200">
                <div class="mb-4 md:mb-0">
                    <h3 class="text-lg font-medium text-gray-900">Daftar Kamar Asrama</h3>
                    <p class="text-sm text-gray-500">Total <?= count($asrama) ?> Asrama</p>
                </div>
                <div class="flex items-center space-x-3">
                    <select
                        class="block w-full md:w-48 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <option>Pilih Asrama</option>
                        <?php foreach ($asrama as $a): ?>
                            <option><?= $a['nama'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="relative">
                        <input type="text"
                            class="block w-full md:w-64 pl-10 pr-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"
                            placeholder="Cari kamar...">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                No. Kamar
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Asrama
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Kapasitas
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Penghuni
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
                        <?php foreach ($kamar as $k): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?= $k['nama_asrama'] ?>-<?= $k['nomor'] ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?= $k['nama_asrama'] ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?= $k['kapasitas'] ?> orang
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $penghuni = $this->Kamar_model->get_penghuni_kamar($k['id']);
                                    if (!empty($penghuni)):
                                        ?>
                                        <div class="flex -space-x-2 overflow-hidden">
                                            <?php foreach ($penghuni as $p): ?>
                                                <img class="inline-block h-8 w-8 rounded-full ring-2 ring-white"
                                                    src="<?= $p['foto'] ? base_url('uploads/santri/' . $p['foto']) : 'https://randomuser.me/api/portraits/men/1.jpg' ?>"
                                                    alt="">
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-sm text-gray-500">-</div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $status_class = '';
                                    if ($k['status'] == 'Penuh')
                                        $status_class = 'bg-green-100 text-green-800';
                                    elseif ($k['status'] == 'Tersedia')
                                        $status_class = 'bg-gray-100 text-gray-800';
                                    elseif ($k['status'] == 'Dalam Perbaikan')
                                        $status_class = 'bg-yellow-100 text-yellow-800';
                                    else
                                        $status_class = 'bg-red-100 text-red-800';
                                    ?>
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $status_class ?>">
                                        <?= $k['status'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-3">
                                        <a href="<?= base_url('asrama/edit_kamar/' . $k['id']) ?>"
                                            class="text-primary hover:text-secondary">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <a href="<?= base_url('asrama/delete_kamar/' . $k['id']) ?>"
                                            class="text-red-500 hover:text-red-700"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus kamar ini?')">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Showing <span class="font-medium">1</span> to <span
                                class="font-medium"><?= count($kamar) < 5 ? count($kamar) : 5 ?></span> of
                            <span class="font-medium"><?= count($kamar) ?></span> results
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                            <a href="#"
                                class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <span class="sr-only">Previous</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </a>
                            <a href="#" aria-current="page"
                                class="z-10 bg-primary/10 border-primary text-primary relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                1
                            </a>
                            <a href="#"
                                class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                2
                            </a>
                            <a href="#"
                                class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                3
                            </a>
                            <a href="#"
                                class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <span class="sr-only">Next</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="penghuni-asrama" class="tab-content hidden">
        <div class="card overflow-hidden">
            <div
                class="flex flex-col md:flex-row md:items-center md:justify-between px-6 py-4 border-b border-gray-200">
                <div class="mb-4 md:mb-0">
                    <h3 class="text-lg font-medium text-gray-900">Daftar Penghuni Asrama</h3>
                    <p class="text-sm text-gray-500">Total <?= $stats['kamar_terisi'] ?> santri tinggal di asrama</p>
                </div>
                <div class="flex items-center space-x-3">
                    <select
                        class="block w-full md:w-48 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <option>Semua Asrama</option>
                        <?php foreach ($asrama as $a): ?>
                            <option><?= $a['nama'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="relative">
                        <input type="text"
                            class="block w-full md:w-64 pl-10 pr-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"
                            placeholder="Cari santri...">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Penghuni Asrama Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nama Santri</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Kamar</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Asrama</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tanggal Masuk</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status</th>
                            <th scope="col"
                                class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($santri as $s): ?>
                            <?php if ($s['kamar_id']): ?>
                                <tr class="hover:bg-gray-50 pagination-item">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <img class="h-10 w-10 rounded-full"
                                                    src="<?= $s['foto'] ? base_url('uploads/santri/' . $s['foto']) : 'https://randomuser.me/api/portraits/men/1.jpg' ?>"
                                                    alt="">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900"><?= $s['nama'] ?></div>
                                                <div class="text-sm text-gray-500"><?= $s['nis'] ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $s['nomor_kamar'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $s['nama_asrama'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= date('d M Y', strtotime($s['created_at'])) ?>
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
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $status_class ?>"><?= $s['status'] ?></span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-end space-x-3">
                                            <a href="<?= base_url('asrama/lihat_penghuni/' . $s['id']) ?>"
                                                class="text-primary hover:text-secondary">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            <a href="<?= base_url('asrama/edit_penghuni/' . $s['id']) ?>"
                                                class="text-accent hover:text-accent/80">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Showing <span class="font-medium">1</span> to <span class="font-medium">4</span> of
                            <span class="font-medium"><?= $stats['kamar_terisi'] ?></span> results
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                            <a href="#"
                                class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <span class="sr-only">Previous</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </a>
                            <a href="#" aria-current="page"
                                class="z-10 bg-primary/10 border-primary text-primary relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                1
                            </a>
                            <a href="#"
                                class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                2
                            </a>
                            <a href="#"
                                class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                3
                            </a>
                            <a href="#"
                                class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <span class="sr-only">Next</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('#navigationTab a');
        const tabContents = document.querySelectorAll('.tab-content');

        document.querySelector('#daftar-kamar').classList.remove('hidden');
        document.querySelector('#navigationTab a[data-tab="daftar-kamar"]').classList.add('border-primary', 'text-primary');

        tabs.forEach(tab => {
            tab.addEventListener('click', function (e) {
                e.preventDefault();

                tabs.forEach(t => {
                    t.classList.remove('border-primary', 'text-primary');
                    t.classList.add('border-transparent', 'text-gray-500');
                });
                this.classList.add('border-primary', 'text-primary');
                this.classList.remove('border-transparent', 'text-gray-500');

                tabContents.forEach(content => {
                    content.classList.add('hidden');
                });

                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId).classList.remove('hidden');
                resetPagination(tabId);
            });
        });

        initSearch('daftar-kamar');
        initSearch('penghuni-asrama');
        initPagination('daftar-kamar');
        initPagination('penghuni-asrama');
    });

    function initSearch(tabId) {
        const searchInput = document.querySelector(`#${tabId} input[type="text"]`);
        const selectFilter = document.querySelector(`#${tabId} select`);

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                filterTable(tabId);
            });
        }

        if (selectFilter) {
            selectFilter.addEventListener('change', function () {
                filterTable(tabId);
            });
        }
    }

    function filterTable(tabId) {
        const searchInput = document.querySelector(`#${tabId} input[type="text"]`);
        const selectFilter = document.querySelector(`#${tabId} select`);
        const table = document.querySelector(`#${tabId} table tbody`);
        const rows = table.querySelectorAll('tr');

        const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
        const filterValue = selectFilter ? selectFilter.value : '';

        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            let shouldShow = true;
            let rowText = '';

            cells.forEach(cell => {
                rowText += cell.textContent.toLowerCase() + ' ';
            });

            if (searchTerm && !rowText.includes(searchTerm)) {
                shouldShow = false;
            }

            if (filterValue && filterValue !== 'Pilih Asrama' && filterValue !== 'Semua Asrama') {
                const asramaCell = row.querySelector('td:nth-child(2)');
                if (asramaCell && !asramaCell.textContent.includes(filterValue)) {
                    shouldShow = false;
                }
            }

            row.style.display = shouldShow ? '' : 'none';
        });

        resetPagination(tabId);
    }

    function initPagination(tabId) {
        const itemsPerPage = 5;
        const table = document.querySelector(`#${tabId} table tbody`);
        const paginationContainer = document.querySelector(`#${tabId} .bg-white.px-4.py-3`);

        if (!table || !paginationContainer) return;

        const rows = Array.from(table.querySelectorAll('tr:not([style*="display: none"])'));
        const totalItems = rows.length;
        const totalPages = Math.ceil(totalItems / itemsPerPage);

        if (!paginationContainer.querySelector('.pagination-controls')) {
            const paginationHTML = `
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-700 showing-info">
                        Showing <span class="font-medium">1</span> to <span class="font-medium">${Math.min(itemsPerPage, totalItems)}</span> of
                        <span class="font-medium">${totalItems}</span> results
                    </p>
                </div>
                <div class="pagination-controls">
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                        <a href="#" class="pagination-prev relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <span class="sr-only">Previous</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        ${Array.from({ length: totalPages }, (_, i) => i + 1).map(page => `
                            <a href="#" data-page="${page}" class="pagination-page ${page === 1 ? 'z-10 bg-primary/10 border-primary text-primary' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'} relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                ${page}
                            </a>
                        `).join('')}
                        <a href="#" class="pagination-next relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <span class="sr-only">Next</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </nav>
                </div>
            </div>
        `;

            paginationContainer.innerHTML = paginationHTML;

            paginationContainer.querySelectorAll('.pagination-page').forEach(pageLink => {
                pageLink.addEventListener('click', function (e) {
                    e.preventDefault();
                    const page = parseInt(this.getAttribute('data-page'));
                    showPage(tabId, page);
                });
            });

            paginationContainer.querySelector('.pagination-prev').addEventListener('click', function (e) {
                e.preventDefault();
                const currentPage = parseInt(paginationContainer.querySelector('.pagination-page.z-10').getAttribute('data-page'));
                if (currentPage > 1) {
                    showPage(tabId, currentPage - 1);
                }
            });

            paginationContainer.querySelector('.pagination-next').addEventListener('click', function (e) {
                e.preventDefault();
                const currentPage = parseInt(paginationContainer.querySelector('.pagination-page.z-10').getAttribute('data-page'));
                if (currentPage < totalPages) {
                    showPage(tabId, currentPage + 1);
                }
            });
        }

        showPage(tabId, 1);
    }

    function showPage(tabId, page) {
        const itemsPerPage = 5;
        const table = document.querySelector(`#${tabId} table tbody`);
        const rows = Array.from(table.querySelectorAll('tr:not([style*="display: none"])'));
        const totalItems = rows.length;
        const paginationContainer = document.querySelector(`#${tabId} .bg-white.px-4.py-3`);

        rows.forEach(row => row.style.display = 'none');

        const startIndex = (page - 1) * itemsPerPage;
        const endIndex = Math.min(startIndex + itemsPerPage, totalItems);

        for (let i = startIndex; i < endIndex; i++) {
            rows[i].style.display = '';
        }

        paginationContainer.querySelectorAll('.pagination-page').forEach(pageLink => {
            pageLink.classList.remove('z-10', 'bg-primary/10', 'border-primary', 'text-primary');
            pageLink.classList.add('bg-white', 'border-gray-300', 'text-gray-500', 'hover:bg-gray-50');

            if (parseInt(pageLink.getAttribute('data-page')) === page) {
                pageLink.classList.add('z-10', 'bg-primary/10', 'border-primary', 'text-primary');
                pageLink.classList.remove('bg-white', 'border-gray-300', 'text-gray-500', 'hover:bg-gray-50');
            }
        });

        const showingInfo = paginationContainer.querySelector('.showing-info');
        if (showingInfo) {
            showingInfo.innerHTML = `
            Showing <span class="font-medium">${startIndex + 1}</span> to <span class="font-medium">${endIndex}</span> of
            <span class="font-medium">${totalItems}</span> results
        `;
        }
    }

    function resetPagination(tabId) {
        initPagination(tabId);
    }
</script>