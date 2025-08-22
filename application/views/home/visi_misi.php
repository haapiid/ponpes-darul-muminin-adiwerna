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
            <span class="ml-1 text-sm font-medium text-primary md:ml-2">Visi & Misi</span>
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
            <a href="<?= base_url('home/sejarah'); ?>" class="block py-3 px-4 mb-2 rounded-lg hover:bg-blue-50 text-gray-700 hover:text-primary transition-colors">
              <i class="fas fa-history mr-2"></i> Sejarah Singkat
            </a>
            <a href="<?= base_url('home/visi_misi'); ?>" class="block py-3 px-4 mb-2 rounded-lg bg-blue-50 text-primary font-medium">
              <i class="fas fa-bullseye mr-2"></i> Visi & Misi
            </a>
            <a href="<?= base_url('home/struktur'); ?>" class="block py-3 px-4 rounded-lg hover:bg-blue-50 text-gray-700 hover:text-primary transition-colors">
              <i class="fas fa-sitemap mr-2"></i> Struktur Organisasi
            </a>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div class="lg:col-span-3 relative z-10">
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
          <div class="p-6 md:p-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-8">
              Visi & Misi <span class="text-primary">Pondok Pesantren Darul Mu'min</span>
            </h2>
            
            <div class="grid md:grid-cols-2 gap-8">
              <!-- Visi -->
              <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100">
                <div class="flex items-center mb-4">
                  <div class="bg-primary/20 text-primary p-3 rounded-full mr-4">
                    <i class="fas fa-eye text-xl"></i>
                  </div>
                  <h3 class="text-xl font-bold text-gray-800">Visi</h3>
                </div>
                <p class="text-gray-600 leading-relaxed">
                  Membentuk generasi Qur'ani penerus perjuangan risalah Nabi yang berakhlak mulia, berilmu, dan siap menghadapi tantangan zaman.
                </p>
              </div>
              
              <!-- Misi -->
              <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100">
                <div class="flex items-center mb-4">
                  <div class="bg-primary/20 text-primary p-3 rounded-full mr-4">
                    <i class="fas fa-bullseye text-xl"></i>
                  </div>
                  <h3 class="text-xl font-bold text-gray-800">Misi</h3>
                </div>
                <ul class="space-y-3 text-gray-600">
                  <li class="flex items-start">
                    <i class="fas fa-check text-primary mt-1 mr-2 text-sm"></i>
                    <span>Memberikan bekal pengetahuan untuk memahami syari'at Islam dari sumber aslinya disertai sanad yang muttashil ila Rasulillah saw.</span>
                  </li>
                  <li class="flex items-start">
                    <i class="fas fa-check text-primary mt-1 mr-2 text-sm"></i>
                    <span>Memberikan dasar-dasar ilmu pengetahuan berlandaskan Al Qur'an dan Al Hadits serta mengikuti Ijma' dan Qiyas ulama' 4 Madzhab dengan haluan Ahlussunnah Waljama'ah.</span>
                  </li>
                  <li class="flex items-start">
                    <i class="fas fa-check text-primary mt-1 mr-2 text-sm"></i>
                    <span>Menanamkan dan mengamalkan ajaran tauhid untuk tercapainya iman yang membuahkan akhlak mulia kepada Allah dan kepada sesama.</span>
                  </li>
                </ul>
              </div>
            </div>
            
            <!-- Tujuan -->
            <div class="mt-8 bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100">
              <div class="flex items-center mb-4">
                <div class="bg-primary/20 text-primary p-3 rounded-full mr-4">
                  <i class="fas fa-flag text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Tujuan</h3>
              </div>
              <div class="grid md:grid-cols-2 gap-4">
                <div class="flex items-start">
                  <div class="bg-primary/10 text-primary p-2 rounded-full mr-3 mt-1">
                    <i class="fas fa-circle text-xs"></i>
                  </div>
                  <span class="text-gray-600">Mencetak generasi yang hafal Al-Qur'an dan memahami kandungannya</span>
                </div>
                <div class="flex items-start">
                  <div class="bg-primary/10 text-primary p-2 rounded-full mr-3 mt-1">
                    <i class="fas fa-circle text-xs"></i>
                  </div>
                  <span class="text-gray-600">Menguasai dasar-dasar ilmu agama melalui kitab kuning</span>
                </div>
                <div class="flex items-start">
                  <div class="bg-primary/10 text-primary p-2 rounded-full mr-3 mt-1">
                    <i class="fas fa-circle text-xs"></i>
                  </div>
                  <span class="text-gray-600">Mengembangkan keterampilan hidup dan kemandirian santri</span>
                </div>
                <div class="flex items-start">
                  <div class="bg-primary/10 text-primary p-2 rounded-full mr-3 mt-1">
                    <i class="fas fa-circle text-xs"></i>
                  </div>
                  <span class="text-gray-600">Mempersiapkan santri untuk menjadi pemimpin masa depan</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>