<div class="container mx-auto px-4 py-6">
     <!-- Header Section -->
     <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
          <div>
               <h1 class="text-3xl font-bold text-gray-800">Tambah Informasi Baru</h1>
               <p class="mt-2 text-gray-600">Isi form berikut untuk menambahkan informasi baru</p>
          </div>
          <div class="mt-4 md:mt-0">
               <a href="<?= base_url('administrator/informasi') ?>"
                    class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-lg transition duration-200 shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
               </a>
          </div>
     </div>

     <!-- Form Section -->
     <div class="bg-white rounded-xl shadow-md p-6">
          <form action="<?= base_url('informasi/store') ?>" method="post" enctype="multipart/form-data">
               <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Jenis Informasi -->
                    <div>
                         <label for="jenis" class="block text-sm font-medium text-gray-700 mb-1">Jenis Informasi</label>
                         <select id="jenis" name="jenis" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                              <option value="">Pilih Jenis Informasi</option>
                              <option value="agenda">Agenda</option>
                              <option value="pengumuman">Pengumuman</option>
                         </select>
                    </div>

                    <!-- Judul -->
                    <div>
                         <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                         <input type="text" id="judul" name="judul" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
               </div>

               <!-- Isi Informasi (Quill Editor) -->
               <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Isi Informasi</label>
                    <div id="editor" style="height: 300px;"></div>
                    <input type="hidden" id="isi" name="isi">
               </div>

               <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Tanggal Mulai -->
                    <div>
                         <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal
                              Mulai</label>
                         <input type="date" id="tanggal_mulai" name="tanggal_mulai"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Tanggal Selesai -->
                    <div>
                         <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal
                              Selesai</label>
                         <input type="date" id="tanggal_selesai" name="tanggal_selesai"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
               </div>

               <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Ditampilkan Mulai -->
                    <div>
                         <label for="ditampilkan_mulai" class="block text-sm font-medium text-gray-700 mb-1">Ditampilkan
                              Mulai</label>
                         <input type="datetime-local" id="ditampilkan_mulai" name="ditampilkan_mulai" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Ditampilkan Sampai -->
                    <div>
                         <label for="ditampilkan_sampai"
                              class="block text-sm font-medium text-gray-700 mb-1">Ditampilkan Sampai</label>
                         <input type="datetime-local" id="ditampilkan_sampai" name="ditampilkan_sampai"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
               </div>

               <!-- Lampiran -->
               <div class="mb-6">
                    <label for="lampiran" class="block text-sm font-medium text-gray-700 mb-1">Lampiran
                         (Opsional)</label>
                    <input type="file" id="lampiran" name="lampiran"
                         class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <p class="mt-1 text-sm text-gray-500">Format: PDF, DOC, DOCX, JPG, PNG (Maks. 5MB)</p>
               </div>

               <!-- Status Aktif -->
               <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <div class="flex items-center">
                         <input id="is_aktif" name="is_aktif" type="checkbox" checked
                              class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                         <label for="is_aktif" class="ml-2 block text-sm text-gray-700">Aktif</label>
                    </div>
               </div>

               <!-- Submit Button -->
               <div class="flex justify-end">
                    <button type="submit"
                         class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200 shadow-md">
                         Simpan Informasi
                    </button>
               </div>
          </form>
     </div>
</div>

<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>
     const quill = new Quill('#editor', {
          theme: 'snow',
          modules: {
               toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                    ['link', 'image'],
                    ['clean']
               ]
          },
          placeholder: 'Tulis isi informasi di sini...'
     });

     document.addEventListener('DOMContentLoaded', function () {
          const now = new Date();
          const year = now.getFullYear();
          const month = String(now.getMonth() + 1).padStart(2, '0');
          const day = String(now.getDate()).padStart(2, '0');
          const hours = String(now.getHours()).padStart(2, '0');
          const minutes = String(now.getMinutes()).padStart(2, '0');

          const datetimeLocal = `${year}-${month}-${day}T${hours}:${minutes}`;
          document.getElementById('ditampilkan_mulai').value = datetimeLocal;
     });

     const form = document.querySelector('form');
     form.onsubmit = function () {
          const editorContent = document.querySelector('#editor .ql-editor').innerHTML;
          document.getElementById('isi').value = editorContent;
          return true;
     };
</script>