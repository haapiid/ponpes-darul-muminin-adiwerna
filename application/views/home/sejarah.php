<section class="bg-gradient-to-b from-blue-50 to-white py-16">
  <div class="container px-4 mx-auto">
    <!-- Breadcrumb -->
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
            <a href="<?= base_url('profil'); ?>" class="ml-1 text-sm font-medium text-gray-600 hover:text-primary md:ml-2">Profil</a>
          </div>
        </li>
        <li aria-current="page">
          <div class="flex items-center">
            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
            <span class="ml-1 text-sm font-medium text-primary md:ml-2">Sejarah</span>
          </div>
        </li>
      </ol>
    </nav>

    <div class="grid lg:grid-cols-4 gap-8">
      <!-- Sidebar -->
      <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-md overflow-hidden sticky top-24">
          <div class="bg-primary p-4 text-gray-700">
            <h3 class="font-bold text-lg flex items-center">
              <i class="fas fa-info-circle mr-2"></i> Menu Profil
            </h3>
          </div>
          <div class="p-4">
            <a href="<?= base_url('home/sejarah'); ?>" class="block py-3 px-4 mb-2 rounded-lg bg-blue-50 text-primary font-medium">
              <i class="fas fa-history mr-2"></i> Sejarah Singkat
            </a>
            <a href="<?= base_url('home/visi_misi'); ?>" class="block py-3 px-4 mb-2 rounded-lg hover:bg-blue-50 text-gray-700 hover:text-primary transition-colors">
              <i class="fas fa-bullseye mr-2"></i> Visi & Misi
            </a>
            <a href="<?= base_url('home/struktur'); ?>" class="block py-3 px-4 rounded-lg hover:bg-blue-50 text-gray-700 hover:text-primary transition-colors">
              <i class="fas fa-sitemap mr-2"></i> Struktur Organisasi
            </a>
          </div>
        </div>
      </div>

      <div class="lg:col-span-3 relative z-10">
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
          <div class="p-6 md:p-8">
            <div class="mb-8">
              <img src="<?= base_url('assets/k1.jpg'); ?>" alt="Sejarah Pondok Pesantren Darul Mu'min" class="w-full h-64 object-cover rounded-lg shadow-md mb-6">
              <h2 class="text-3xl font-bold text-gray-800 mb-6">
                Sejarah <span class="text-primary">Pondok Pesantren Darul Mu'min</span>
              </h2>
              
              <div class="prose max-w-none">
                <p class="text-gray-600 mb-4 leading-relaxed">
                  Pondok Pesantren Darul Mu'min berdiri di atas tanah seluas ±140 m² di lingkungan yang asri dan tenang di Desa Ujungrusi, Adiwerna, Tegal. Area ini sebelumnya merupakan lahan perkebunan tebu yang kemudian berkembang menjadi kawasan pemukiman baru.
                </p>

                <p class="text-gray-600 mb-4 leading-relaxed">
                  Pesantren ini didirikan oleh KH. Muhammad Khafid Mu'arif, kelahiran Demak, 20 Mei 1982, yang telah berpengalaman mengasuh dua pondok sebelumnya: Pondok At-Tholibiyyah Talang dan Pondok Ar-Rohman Slawi. Pondok Darul Mu'min lahir sebagai refleksi dari pengalaman dan cita-cita beliau untuk mengembangkan pendidikan Islam yang lebih komprehensif.
                </p>

                <div class="bg-blue-50 border-l-4 border-primary p-4 my-6 rounded-r-lg">
                  <h4 class="font-bold text-gray-800 mb-2">Tiga Pilar Pendidikan</h4>
                  <ul class="list-disc pl-5 space-y-2 text-gray-700">
                    <li>Tafsir dan Ulumul Qur'an</li>
                    <li>Tahfidzul Qur'an</li>
                    <li>Kajian Kitab Kuning (Kitab Salaf)</li>
                  </ul>
                </div>

                <p class="text-gray-600 mb-4 leading-relaxed">
                  Meski berpegang pada metode salaf, para santri tetap diberi kesempatan mengikuti pendidikan formal di luar pondok. Selain itu, pondok ini juga menjadi pusat pendidikan lanjutan Metode Tilaawati, dengan program M3: Membaca – Menulis – Memahami Al-Qur'an, yang terinspirasi dari visi KH. Imron Ahmadi.
                </p>
                
                <p class="text-gray-600 leading-relaxed">
                  Dengan semangat pembaruan tanpa meninggalkan tradisi, Pondok Pesantren Darul Mu'min diharapkan menjadi pusat pendidikan Islam yang berkualitas dan memberikan manfaat luas bagi umat, bangsa, dan negara, serta senantiasa diridhai Allah SWT.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>