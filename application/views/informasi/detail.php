<div class="container mx-auto px-4 py-6">
     <!-- Header Section -->
     <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
          <div>
               <h1 class="text-3xl font-bold text-gray-800">Detail Informasi</h1>
               <p class="mt-2 text-gray-600">Informasi lengkap tentang <?= $informasi->judul ?></p>
          </div>
          <div class="mt-4 md:mt-0 flex space-x-3">
               <a href="<?= base_url('informasi/edit/' . $informasi->id) ?>"
                    class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white font-medium rounded-lg transition duration-200 shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit
               </a>
               <button onclick="history.back()"
                    class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-lg transition duration-200 shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
               </button>
          </div>
     </div>

     <!-- Main Content -->
     <div class="bg-white rounded-xl shadow-md overflow-hidden">
          <!-- Header Card -->
          <div class="bg-gradient-to-r from-blue-50 to-purple-50 p-6 border-b border-gray-200">
               <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div>
                         <span
                              class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                        <?= $informasi->jenis == 'agenda' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' ?>">
                              <?= ucfirst($informasi->jenis) ?>
                         </span>
                         <h2 class="mt-3 text-2xl font-bold text-gray-800"><?= $informasi->judul ?></h2>

                         <div class="mt-2 flex items-center text-sm text-gray-500">
                              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none"
                                   viewBox="0 0 24 24" stroke="currentColor">
                                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                              </svg>
                              Dibuat oleh: <?= $informasi->nama_pembuat ?> (<?= $informasi->role_pembuat ?>)
                         </div>
                    </div>

                    <div class="mt-4 md:mt-0">
                         <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                        <?= $informasi->is_aktif ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                              <?= $informasi->is_aktif ? 'Aktif' : 'Tidak Aktif' ?>
                         </span>
                    </div>
               </div>
          </div>

          <!-- Timeline Information -->
          <div class="p-6 border-b border-gray-200">
               <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Tanggal Mulai -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                         <div class="flex items-center">
                              <div class="p-2 rounded-full bg-blue-100 text-blue-600 mr-3">
                                   <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                             d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                   </svg>
                              </div>
                              <div>
                                   <h3 class="text-sm font-medium text-gray-500">Tanggal Mulai</h3>
                                   <p class="mt-1 text-lg font-semibold text-gray-900">
                                        <?= $informasi->tanggal_mulai ? date('d M Y', strtotime($informasi->tanggal_mulai)) : '-' ?>
                                   </p>
                              </div>
                         </div>
                    </div>

                    <!-- Tanggal Selesai -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                         <div class="flex items-center">
                              <div class="p-2 rounded-full bg-blue-100 text-blue-600 mr-3">
                                   <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                             d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                   </svg>
                              </div>
                              <div>
                                   <h3 class="text-sm font-medium text-gray-500">Tanggal Selesai</h3>
                                   <p class="mt-1 text-lg font-semibold text-gray-900">
                                        <?= $informasi->tanggal_selesai ? date('d M Y', strtotime($informasi->tanggal_selesai)) : '-' ?>
                                   </p>
                              </div>
                         </div>
                    </div>

                    <!-- Periode Tampil -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                         <div class="flex items-center">
                              <div class="p-2 rounded-full bg-purple-100 text-purple-600 mr-3">
                                   <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                             d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                   </svg>
                              </div>
                              <div>
                                   <h3 class="text-sm font-medium text-gray-500">Ditampilkan</h3>
                                   <p class="mt-1 text-sm font-semibold text-gray-900">
                                        <?= date('d M Y H:i', strtotime($informasi->ditampilkan_mulai)) ?>
                                   </p>
                                   <?php if ($informasi->ditampilkan_sampai): ?>
                                        <p class="text-sm font-semibold text-gray-900">
                                             s/d <?= date('d M Y H:i', strtotime($informasi->ditampilkan_sampai)) ?>
                                        </p>
                                   <?php endif; ?>
                              </div>
                         </div>
                    </div>
               </div>
          </div>

          <!-- Content Section -->
          <div class="p-6 border-b border-gray-200">
               <h3 class="text-lg font-medium text-gray-900 mb-4">Isi Informasi</h3>
               <div class="prose max-w-none border border-gray-200 rounded-lg p-4">
                    <?= $informasi->isi ?>
               </div>
          </div>

          <!-- Attachment Section -->
          <?php if ($informasi->lampiran): ?>
               <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Lampiran</h3>
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                         <div class="p-2 rounded-full bg-gray-200 text-gray-600 mr-3">
                              <?php
                              $file_ext = pathinfo($informasi->lampiran, PATHINFO_EXTENSION);
                              $icon_class = '';

                              switch (strtolower($file_ext)) {
                                   case 'pdf':
                                        $icon_class = 'text-red-500';
                                        $icon = 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z';
                                        break;
                                   case 'doc':
                                   case 'docx':
                                        $icon_class = 'text-blue-500';
                                        $icon = 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z';
                                        break;
                                   case 'jpg':
                                   case 'jpeg':
                                   case 'png':
                                   case 'gif':
                                        $icon_class = 'text-green-500';
                                        $icon = 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z';
                                        break;
                                   default:
                                        $icon_class = 'text-gray-500';
                                        $icon = 'M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z';
                              }
                              ?>
                              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 <?= $icon_class ?>" fill="none"
                                   viewBox="0 0 24 24" stroke="currentColor">
                                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $icon ?>" />
                              </svg>
                         </div>
                         <div class="flex-1 min-w-0">
                              <p class="text-sm font-medium text-gray-900 truncate">
                                   <?= $informasi->lampiran ?>
                              </p>
                              <p class="text-sm text-gray-500">
                                   <?= strtoupper($file_ext) ?> File
                              </p>
                         </div>
                         <div class="ml-4">
                              <a href="<?= base_url('informasi/download/' . $informasi->id) ?>"
                                   class="text-blue-600 hover:text-blue-900" title="Download Lampiran">
                                   <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                             d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                   </svg>
                              </a>
                         </div>
                    </div>
               </div>
          <?php endif; ?>

          <!-- Metadata Section -->
          <div class="p-6">
               <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-500">
                    <div>
                         <h4 class="font-medium text-gray-700">Dibuat</h4>
                         <p><?= date('d M Y H:i', strtotime($informasi->created_at)) ?></p>
                    </div>
                    <div>
                         <h4 class="font-medium text-gray-700">Diperbarui</h4>
                         <p><?= date('d M Y H:i', strtotime($informasi->updated_at)) ?></p>
                    </div>
               </div>
          </div>
     </div>
</div>

<style>
     h1 {
          font-size: 20px !important;
     }

     .prose {
          max-width: 100%;
     }

     .prose img {
          max-width: 100%;
          height: auto;
          border-radius: 0.375rem;
          margin: 1rem 0;
     }

     .prose iframe {
          max-width: 100%;
          border-radius: 0.375rem;
          margin: 1rem 0;
     }

     .prose table {
          width: 100%;
          border-collapse: collapse;
          margin: 1rem 0;
     }

     .prose table th,
     .prose table td {
          border: 1px solid #e5e7eb;
          padding: 0.5rem;
     }

     .prose table th {
          background-color: #f3f4f6;
     }
</style>