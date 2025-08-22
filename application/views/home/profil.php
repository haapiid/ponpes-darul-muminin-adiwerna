<section class="bg-gradient-to-b from-blue-50 to-white py-16">
  <div class="container px-4 mx-auto">
    <nav class="flex mb-8" aria-label="Breadcrumb">
      <ol class="inline-flex items-center space-x-1 md:space-x-2">
        <li class="inline-flex items-center">
          <a href="<?= base_url(); ?>" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-primary">
            <i class="fas fa-home mr-2"></i> Home
          </a>
        </li>
        <li aria-current="page">
          <div class="flex items-center">
            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
            <span class="ml-1 text-sm font-medium text-primary md:ml-2">Profil</span>
          </div>
        </li>
      </ol>
    </nav>

    <div class="grid lg:grid-cols-4 gap-8">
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
            <div class="flex flex-col md:flex-row items-center gap-8">
              <div class="md:w-2/3">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">
                  Tentang <span class="text-primary">Pondok Pesantren Darul Mu'min</span>
                </h2>
                <p class="text-gray-600 mb-4 leading-relaxed">
                  Pondok Pesantren Darul Mu'min merupakan lembaga pendidikan Islam modern yang berkomitmen pada pembentukan generasi yang cerdas, berakhlak, dan siap menghadapi tantangan zaman. 
                </p>
                <p class="text-gray-600 mb-6 leading-relaxed">
                  Kami menggabungkan kekuatan tradisi pesantren salaf dengan pendekatan pendidikan kontemporer untuk menciptakan lingkungan belajar yang holistik dan berkarakter.
                </p>
                <div class="flex flex-wrap gap-4 mb-6">
                  <div class="bg-blue-100 text-blue-800 px-4 py-2 rounded-full text-sm font-medium">
                    <i class="fas fa-mosque mr-1"></i> Pendidikan Islami
                  </div>
                  <div class="bg-blue-100 text-blue-800 px-4 py-2 rounded-full text-sm font-medium">
                    <i class="fas fa-book-quran mr-1"></i> Kitab Kuning
                  </div>
                  <div class="bg-blue-100 text-blue-800 px-4 py-2 rounded-full text-sm font-medium">
                    <i class="fas fa-laptop-code mr-1"></i> Teknologi
                  </div>
                </div>
              </div>
              <div class="md:w-1/3">
                <img src="<?= base_url('assets/logo.png'); ?>" alt="Pondok Pesantren Darul Mu'min" class="w-full h-auto rounded-xl shadow-lg transform hover:scale-105 transition-transform duration-500">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>