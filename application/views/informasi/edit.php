<div class="container mx-auto px-4 py-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Edit Informasi</h1>
            <p class="mt-2 text-gray-600">Perbarui informasi yang sudah ada</p>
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
        <form action="<?= base_url('informasi/update/' . $informasi->id) ?>" method="post"
            enctype="multipart/form-data">
            <input type="hidden" name="_method" value="PUT">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Jenis Informasi -->
                <div>
                    <label for="jenis" class="block text-sm font-medium text-gray-700 mb-1">Jenis Informasi</label>
                    <select id="jenis" name="jenis" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="agenda" <?= $informasi->jenis == 'agenda' ? 'selected' : '' ?>>Agenda</option>
                        <option value="pengumuman" <?= $informasi->jenis == 'pengumuman' ? 'selected' : '' ?>>Pengumuman
                        </option>
                    </select>
                </div>

                <!-- Judul -->
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                    <input type="text" id="judul" name="judul" value="<?= $informasi->judul ?>" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <!-- Isi Informasi (Quill Editor) -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Isi Informasi</label>
                <div id="editor" style="height: 300px;"><?= $informasi->isi ?></div>
                <input type="hidden" id="isi" name="isi" value="<?= htmlspecialchars($informasi->isi) ?>">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Tanggal Mulai -->
                <div>
                    <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal
                        Mulai</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="<?= $informasi->tanggal_mulai ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal
                        Selesai</label>
                    <input type="date" id="tanggal_selesai" name="tanggal_selesai"
                        value="<?= $informasi->tanggal_selesai ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="ditampilkan_mulai" class="block text-sm font-medium text-gray-700 mb-1">Ditampilkan
                        Mulai</label>
                    <input type="datetime-local" id="ditampilkan_mulai" name="ditampilkan_mulai"
                        value="<?= date('Y-m-d\TH:i', strtotime($informasi->ditampilkan_mulai)) ?>" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label for="ditampilkan_sampai" class="block text-sm font-medium text-gray-700 mb-1">Ditampilkan
                        Sampai</label>
                    <input type="datetime-local" id="ditampilkan_sampai" name="ditampilkan_sampai"
                        value="<?= $informasi->ditampilkan_sampai ? date('Y-m-d\TH:i', strtotime($informasi->ditampilkan_sampai)) : '' ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="mb-6">
                <label for="lampiran" class="block text-sm font-medium text-gray-700 mb-1">Lampiran (Opsional)</label>

                <?php if ($informasi->lampiran): ?>
                    <div class="flex items-center mb-2">
                        <a href="<?= base_url('uploads/informasi/' . $informasi->lampiran) ?>" target="_blank"
                            class="text-blue-600 hover:underline mr-3">
                            <?= $informasi->lampiran ?>
                        </a>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="hapus_lampiran" class="form-checkbox h-4 w-4 text-red-600">
                            <span class="ml-2 text-sm text-gray-600">Hapus lampiran</span>
                        </label>
                    </div>
                <?php endif; ?>

                <input type="file" id="lampiran" name="lampiran"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-1 text-sm text-gray-500">Format: PDF, DOC, DOCX, JPG, PNG (Maks. 5MB)</p>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <div class="flex items-center">
                    <input id="is_aktif" name="is_aktif" type="checkbox" <?= $informasi->is_aktif ? 'checked' : '' ?>
                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="is_aktif" class="ml-2 block text-sm text-gray-700">Aktif</label>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200 shadow-md">
                    Perbarui Informasi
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
        }
    });

    const form = document.querySelector('form');
    form.onsubmit = function () {
        const editorContent = document.querySelector('#editor .ql-editor').innerHTML;
        document.getElementById('isi').value = editorContent;
        return true;
    };
</script>