<section class="bg-gradient-to-b from-blue-50 to-white py-16">
  <div class="container px-4 mx-auto">
    <nav class="flex mb-8" aria-label="Breadcrumb">
      <ol class="inline-flex items-center space-x-1 md:space-x-2">
        <li class="inline-flex items-center">
          <a href="<?= base_url(); ?>" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-primary">
            <i class="fas fa-home mr-2"></i> Home
          </a>
        </li>
        <li>
          <div class="flex items-center">
            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
            <a href="<?= base_url('pendaftaran'); ?>" class="ml-1 text-sm font-medium text-gray-600 hover:text-primary md:ml-2">Pendaftaran</a>
          </div>
        </li>
        <li aria-current="page">
          <div class="flex items-center">
            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
            <span class="ml-1 text-sm font-medium text-primary md:ml-2">Alur Pendaftaran</span>
          </div>
        </li>
      </ol>
    </nav>

    <div class="text-center mb-12">
      <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
        Pendaftaran <span class="text-primary">Santri Baru</span>
      </h2>
      <p class="text-lg text-gray-600 max-w-3xl mx-auto">
        Bergabunglah dengan keluarga besar Pondok Pesantren Darul Mu'min untuk pendidikan Islam yang berkualitas
      </p>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
      <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden" >
          <div class="p-6 md:p-8">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">
              <i class="fas fa-project-diagram text-primary mr-2"></i> Alur Pendaftaran
            </h3>
            
            <div class="mb-8">
              <h4 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-globe text-blue-500 mr-2"></i> Pendaftaran Online
              </h4>
              <div class="space-y-4">
                <?php 
                $steps = [
                  'Kunjungi situs web pendaftaran santri',
                  'Buat akun atau login (jika sudah pernah mendaftar)',
                  'Isi formulir pendaftaran secara lengkap',
                  'Unggah dokumen persyaratan',
                  'Lakukan pembayaran biaya pendaftaran',
                  'Cetak atau simpan bukti pendaftaran',
                  'Tunggu proses verifikasi admin',
                  'Daftar ulang jika dinyatakan diterima'
                ];
                
                foreach ($steps as $i => $step): ?>
                <div class="flex items-start">
                  <div class="bg-primary/10 text-primary p-2 rounded-full mr-3 flex-shrink-0">
                    <span class="font-bold"><?= $i+1 ?></span>
                  </div>
                  <p class="text-gray-600"><?= $step ?></p>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
            
            <div>
              <h4 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-building text-green-500 mr-2"></i> Pendaftaran Offline
              </h4>
              <div class="space-y-4">
                <?php 
                $steps = [
                  'Mengisi formulir pendaftaran secara langsung',
                  'Melengkapi syarat dan menyerahkan berkas ke sekretariat Ponpes'
                ];
                
                foreach ($steps as $i => $step): ?>
                <div class="flex items-start">
                  <div class="bg-primary/10 text-primary p-2 rounded-full mr-3 flex-shrink-0">
                    <span class="font-bold"><?= $i+1 ?></span>
                  </div>
                  <p class="text-gray-600"><?= $step ?></p>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="space-y-8">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden" data-aos-delay="100">
          <div class="bg-primary p-6 text-gray-700">
            <h3 class="text-xl font-bold flex items-center">
              <i class="fas fa-clipboard-check mr-2"></i> Persyaratan
            </h3>
          </div>
          <div class="p-6">
            <ul class="space-y-3">
              <?php 
              $requirements = [
                'Mengisi Formulir Pendaftaran',
                'Fotokopi Akta Kelahiran (2 lembar)',
                'Fotokopi Kartu Keluarga (KK) (2 lembar)',
                'Fotokopi KTP Orang Tua (2 lembar)',
                'Pas Foto 3x4 berwarna (2 lembar)',
                'Melunasi Administrasi Pondok Pesantren'
              ];
              
              foreach ($requirements as $req): ?>
              <li class="flex items-start">
                <i class="fas fa-check text-primary mr-2 mt-1"></i>
                <span class="text-gray-600"><?= $req ?></span>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg overflow-hidden"  data-aos-delay="200">
          <div class="bg-primary p-6 text-gray-700">
            <h3 class="text-xl font-bold flex items-center">
              <i class="fas fa-money-bill-wave mr-2"></i> Biaya Pendaftaran
            </h3>
          </div>
          <div class="p-6">
            <div class="overflow-x-auto">
              <table class="w-full">
                <thead>
                  <tr class="bg-gray-100">
                    <th class="text-left py-2 px-3 font-semibold text-gray-700">Komponen</th>
                    <th class="text-right py-2 px-3 font-semibold text-gray-700">Jumlah</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                  <?php 
                  $fees = [
                    ['Uang Pendaftaran', 'Rp. 50.000'],
                    ['Uang Gedung', 'Rp. 50.000'],
                    ['Uang Kitab', 'Rp. 100.000'],
                    ['Uang Mushaf', 'Rp. 50.000'],
                    ['Loker', 'Rp. 200.000'],
                    ['Uang Makan (1 bulan)', 'Rp. 350.000'],
                    ['Uang Syahriyah (1 bulan)', 'Rp. 50.000']
                  ];
                  
                  foreach ($fees as $fee): ?>
                  <tr>
                    <td class="py-2 px-3 text-gray-600"><?= $fee[0] ?></td>
                    <td class="py-2 px-3 text-right text-gray-600"><?= $fee[1] ?></td>
                  </tr>
                  <?php endforeach; ?>
                  <tr class="bg-blue-50 font-bold">
                    <td class="py-2 px-3 text-gray-800">Total Biaya Pendaftaran</td>
                    <td class="py-2 px-3 text-right text-primary">Rp. 850.000</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="mt-4 p-3 bg-yellow-50 rounded-lg border border-yellow-200">
              <p class="text-sm text-yellow-800">
                <i class="fas fa-info-circle mr-1"></i> Catatan: Uang makan dan uang syahriyah dibayar setiap bulan sebesar <strong>Rp. 400.000</strong>
              </p>
            </div>
          </div>
        </div>
        
        <div class="text-center"  data-aos-delay="300">
          <a href="<?= base_url('pendaftaran/formulir'); ?>" class="btn-primary inline-flex items-center px-8 py-3 text-lg">
            <i class="fas fa-edit mr-2"></i> Daftar Sekarang
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
