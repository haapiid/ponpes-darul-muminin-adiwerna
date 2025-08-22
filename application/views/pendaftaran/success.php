<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden text-center">
            <div class="p-8">
                <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 mb-6">
                    <svg class="h-16 w-16 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Pendaftaran Berhasil!</h2>
                <p class="text-lg text-gray-600 mb-6">Terima kasih telah mendaftar di Pondok Pesantren Darul Mu'min.</p>
                
                <div class="bg-blue-50 rounded-lg p-4 mb-8 inline-block">
                    <p class="text-sm text-gray-600">Nomor Pendaftaran</p>
                    <p class="text-2xl font-bold text-blue-600">PSB-<?= str_pad($id_pendaftaran, 5, '0', STR_PAD_LEFT) ?></p>
                </div>
                
                <p class="text-gray-600 mb-8">
                    Kami telah mengirimkan detail pendaftaran ke email Anda (jika ada). 
                    Silakan simpan nomor pendaftaran ini untuk keperluan selanjutnya.
                </p>
                
                <div class="bg-gray-50 rounded-lg p-6 text-left mb-8">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Langkah Selanjutnya:</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <span class="flex-shrink-0 h-6 w-6 text-blue-600 mr-3">1</span>
                            <span class="text-gray-600">Tim kami akan menghubungi Anda untuk konfirmasi pendaftaran dalam 1-3 hari kerja.</span>
                        </li>
                        <li class="flex items-start">
                            <span class="flex-shrink-0 h-6 w-6 text-blue-600 mr-3">2</span>
                            <span class="text-gray-600">Persiapkan dokumen asli untuk verifikasi saat datang ke pesantren.</span>
                        </li>
                        <li class="flex items-start">
                            <span class="flex-shrink-0 h-6 w-6 text-blue-600 mr-3">3</span>
                            <span class="text-gray-600">Ikuti tes masuk sesuai jadwal yang akan diinformasikan kemudian.</span>
                        </li>
                    </ul>
                </div>

                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="<?= base_url() ?>" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-300">
                        <i class="fas fa-home mr-2"></i> Kembali ke Beranda
                    </a>
                    <a href="<?= base_url('kontak') ?>" class="px-6 py-3 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium rounded-lg transition duration-300">
                        <i class="fas fa-phone-alt mr-2"></i> Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>