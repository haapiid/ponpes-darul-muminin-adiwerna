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
        <li aria-current="page">
          <div class="flex items-center">
            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
            <span class="ml-1 text-sm font-medium text-primary md:ml-2">Kontak</span>
          </div>
        </li>
      </ol>
    </nav>

    <!-- Header Section -->
    <div class="text-center mb-12" >
      <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
        Hubungi <span class="text-primary">Kami</span>
      </h2>
      <p class="text-lg text-gray-600 max-w-3xl mx-auto">
        Silakan hubungi kami untuk informasi lebih lanjut tentang Pondok Pesantren Darul Mu'min
      </p>
    </div>

    <!-- Contact Cards -->
    <div class="grid md:grid-cols-3 gap-8 mb-12" >
      <!-- Location -->
      <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
        <div class="p-6 text-center">
          <div class="bg-blue-100 text-blue-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-map-marker-alt text-2xl"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-800 mb-2">Lokasi</h3>
          <p class="text-gray-600">
            Jl. Seroja Gg. Pemuda Pancasila, Dk. Kesaden, Desa Ujungrusi RT 38 RW 03, Kec. Adiwerna, Kab. Tegal, Jawa Tengah
          </p>
        </div>
      </div>
      
      <!-- Contact -->
      <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
        <div class="p-6 text-center">
          <div class="bg-green-100 text-green-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-phone-alt text-2xl"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-800 mb-2">Kontak</h3>
          <div class="space-y-2">
            <p class="text-gray-600">
              <a href="tel:085184616366" class="hover:text-primary transition-colors">
                <i class="fas fa-phone mr-2"></i> 0851-8461-6366
              </a>
            </p>
            <p class="text-gray-600">
              <a href="https://wa.me/6285184616366" target="_blank" class="hover:text-primary transition-colors">
                <i class="fab fa-whatsapp mr-2"></i> 0851-8461-6366
              </a>
            </p>
          </div>
        </div>
      </div>
      
      <!-- Email -->
      <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
        <div class="p-6 text-center">
          <div class="bg-red-100 text-red-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-envelope text-2xl"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-800 mb-2">Email</h3>
          <p class="text-gray-600">
            <a href="mailto:darulmumin4@gmail.com" class="hover:text-primary transition-colors">
              darulmumin4@gmail.com
            </a>
          </p>
        </div>
      </div>
    </div>

    <!-- Map -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden" >
      <div class="ratio ratio-16x9">
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d2720.10652509525!2d109.12330311765848!3d-6.935555727720727!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6fb9007e7cba97%3A0xd67f4de681c9a199!2sPON%20PES%20DARUL%20MU'MIN!5e0!3m2!1sid!2sid!4v1747801725220!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy"></iframe>
      </div>
    </div>

    <!-- Social Media -->
    <div class="mt-12 text-center" >
      <h3 class="text-xl font-bold text-gray-800 mb-4">Media Sosial Kami</h3>
      <div class="flex justify-center space-x-4">
        <a href="#" class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 transition-colors">
          <i class="fab fa-facebook-f"></i>
        </a>
        <a href="#" class="w-12 h-12 rounded-full bg-pink-600 text-white flex items-center justify-center hover:bg-pink-700 transition-colors">
          <i class="fab fa-instagram"></i>
        </a>
        <a href="#" class="w-12 h-12 rounded-full bg-red-600 text-white flex items-center justify-center hover:bg-red-700 transition-colors">
          <i class="fab fa-youtube"></i>
        </a>
        <a href="#" class="w-12 h-12 rounded-full bg-green-500 text-white flex items-center justify-center hover:bg-green-600 transition-colors">
          <i class="fab fa-whatsapp"></i>
        </a>
      </div>
    </div>
  </div>
</section>
