<div class="container mx-auto px-4 py-6">
     <!-- Header Section -->
     <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
          <div>
               <h1 class="text-3xl font-bold text-gray-800">Manajemen Informasi</h1>
               <p class="mt-2 text-gray-600">Kelola informasi agenda dan pengumuman</p>
          </div>
          <div class="mt-4 md:mt-0">
               <a href="<?= base_url('informasi/create') ?>"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200 shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Tambah Informasi
               </a>
          </div>
     </div>

     <!-- Stats Cards -->
     <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
          <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
               <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                              stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                   d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                         </svg>
                    </div>
                    <div class="ml-4">
                         <h3 class="text-sm font-medium text-gray-500">Total Informasi</h3>
                         <p class="text-2xl font-semibold text-gray-800"><?= $total_informasi ?></p>
                    </div>
               </div>
          </div>

          <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500">
               <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                              stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                   d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                         </svg>
                    </div>
                    <div class="ml-4">
                         <h3 class="text-sm font-medium text-gray-500">Agenda</h3>
                         <p class="text-2xl font-semibold text-gray-800"><?= $total_agenda ?></p>
                    </div>
               </div>
          </div>

          <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
               <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                              stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                   d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                         </svg>
                    </div>
                    <div class="ml-4">
                         <h3 class="text-sm font-medium text-gray-500">Pengumuman</h3>
                         <p class="text-2xl font-semibold text-gray-800"><?= $total_pengumuman ?></p>
                    </div>
               </div>
          </div>

          <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
               <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                              stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                   d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                         </svg>
                    </div>
                    <div class="ml-4">
                         <h3 class="text-sm font-medium text-gray-500">Aktif</h3>
                         <p class="text-2xl font-semibold text-gray-800"><?= $total_aktif ?></p>
                    </div>
               </div>
          </div>
     </div>

     <!-- Search and Filter Section -->
     <form method="get" class="bg-white rounded-xl shadow-md p-6 mb-6">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
               <div class="w-full md:w-64">
                    <div class="relative">
                         <input type="text" name="keyword" value="" placeholder="Cari informasi..."
                              class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                         <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none"
                                   viewBox="0 0 24 24" stroke="currentColor">
                                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                              </svg>
                         </div>
                    </div>
               </div>
               <div class="flex items-center gap-3 flex-wrap">
                    <select name="jenis"
                         class="w-full md:w-48 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500">
                         <option value="">Semua Jenis</option>
                         <option value="agenda">Agenda</option>
                         <option value="pengumuman">Pengumuman</option>
                    </select>

                    <select name="status"
                         class="w-full md:w-48 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500">
                         <option value="">Semua Status</option>
                         <option value="1">Aktif</option>
                         <option value="0">Tidak Aktif</option>
                    </select>

                    <div class="relative w-full md:w-48">
                         <input type="date" name="tanggal_mulai"
                              class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500">
                    </div>

                    <div class="relative w-full md:w-48">
                         <input type="date" name="tanggal_selesai"
                              class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500">
                    </div>

                    <div class="flex gap-2">
                         <button type="submit"
                              class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">Filter</button>
                         <a href="<?= base_url('administrator/informasi') ?>"
                              class="px-4 py-2 bg-gray-200 text-gray-800 text-sm rounded-lg hover:bg-gray-300">Reset</a>
                    </div>
               </div>
          </div>
     </form>

     <!-- Informasi Table -->
     <div class="bg-white rounded-xl shadow-md overflow-hidden">
          <div class="overflow-x-auto">
               <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                         <tr>
                              <th scope="col"
                                   class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                   No.</th>
                              <th scope="col"
                                   class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                   Jenis</th>
                              <th scope="col"
                                   class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                   Judul</th>
                              <th scope="col"
                                   class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                   Tanggal Mulai</th>
                              <th scope="col"
                                   class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                   Tanggal Selesai</th>
                              <th scope="col"
                                   class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                   Status</th>
                              <th scope="col"
                                   class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                   Aksi</th>
                         </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                         <?php if (!empty($informasi)): ?>
                              <?php $no = $start; ?>
                              <?php foreach ($informasi as $info): ?>
                                   <tr class="hover:bg-gray-50 transition duration-150">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= $no++ ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                             <span
                                                  class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    <?= $info->jenis == 'agenda' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' ?>">
                                                  <?= ucfirst($info->jenis) ?>
                                             </span>
                                        </td>
                                        <td class="px-6 py-4">
                                             <div class="text-sm font-medium text-gray-900"><?= $info->judul ?></div>
                                             <div class="text-sm text-gray-500 truncate max-w-xs">
                                                  <?= character_limiter(strip_tags($info->isi), 50) ?>
                                             </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                             <?= date('d M Y', strtotime($info->tanggal_mulai)) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                             <?= date('d M Y', strtotime($info->tanggal_selesai)) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                             <span
                                                  class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    <?= $info->is_aktif == '1' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                                  <?= $info->is_aktif == '1' ? 'Aktif' : 'Tidak Aktif' ?>
                                             </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                             <div class="flex justify-end space-x-2">
                                                  <a href="<?= base_url('informasi/detail/' . $info->id) ?>"
                                                       class="text-blue-600 hover:text-blue-900" title="Detail">
                                                       <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                 d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                 d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                       </svg>
                                                  </a>
                                                  <a href="<?= base_url('informasi/edit/' . $info->id) ?>"
                                                       class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                                       <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                 d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                       </svg>
                                                  </a>
                                                  <a href="<?= base_url('informasi/delete/' . $info->id) ?>"
                                                       class="text-red-600 hover:text-red-900" title="Hapus"
                                                       onclick="return confirm('Apakah Anda yakin ingin menghapus informasi ini?')">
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
                         <?php else: ?>
                              <tr>
                                   <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada data
                                        ditemukan</td>
                              </tr>
                         <?php endif; ?>
                    </tbody>
               </table>
          </div>
          <div class="flex items-center justify-between p-6">
               <div class="text-sm text-gray-500">
                    Menampilkan <?= $start ?> sampai <?= $end ?> dari <?= $total ?> entri
               </div>
               <div class="flex space-x-2">
                    <?= $pagination ?>
               </div>
          </div>
     </div>
</div>