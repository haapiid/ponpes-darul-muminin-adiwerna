<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Konfirmasi Pembayaran</h1>
        <p class="mt-2 text-sm text-gray-600">Lengkapi form berikut untuk mengajukan pembayaran</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Detail Tagihan</h3>
            <div class="space-y-2">
                <p class="text-sm text-gray-600"><span class="font-medium">Santri:</span> <?= $santri['nama'] ?></p>
                <p class="text-sm text-gray-600"><span class="font-medium">NIS:</span> <?= $santri['nis'] ?></p>
                <p class="text-sm text-gray-600"><span class="font-medium">Jenis Pembayaran:</span>
                    <?= $payment['jenis_pembayaran'] ?></p>
                <p class="text-sm text-gray-600"><span class="font-medium">Jumlah:</span> Rp
                    <?= number_format($payment['jumlah'], 0, ',', '.') ?></p>
                <p class="text-sm text-gray-600"><span class="font-medium">Status:</span>
                    <span
                        class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                        <?= $payment['status'] ?>
                    </span>
                </p>
            </div>
        </div>

        <div>
            <form action="<?= base_url('administrator/tagihan_saya/proses_bayar') ?>" method="POST"
                enctype="multipart/form-data">
                <input type="hidden" name="payment_id" value="<?= $payment['id'] ?>">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran</label>
                    <select name="metode_pembayaran" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all duration-200">
                        <option value="">Pilih Metode</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="E-Wallet">E-Wallet</option>
                        <option value="Tunai">Tunai</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bukti Pembayaran</label>
                    <div class="mt-1 flex items-center">
                        <label for="bukti_pembayaran" class="cursor-pointer">
                            <span
                                class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                                Unggah Bukti
                            </span>
                            <input id="bukti_pembayaran" name="bukti_pembayaran" type="file" class="sr-only"
                                accept="image/*" required>
                        </label>
                        <span id="file-name" class="ml-2 text-sm text-gray-500"></span>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Format: JPG/PNG (maks. 2MB)</p>
                </div>

                <div class="flex justify-end">
                    <a href="<?= $this->session->userdata('tagihan_referer') ?? base_url('administrator/tagihan_saya') ?>"
                        class="mr-3 inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Ajukan Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('bukti_pembayaran').addEventListener('change', function (e) {
        const fileName = e.target.files[0]?.name || 'Tidak ada file dipilih';
        document.getElementById('file-name').textContent = fileName;
    });
</script>