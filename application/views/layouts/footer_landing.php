<footer class="bg-gray-900 text-white pt-16 pb-8">
  <div class="container mx-auto px-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
      <div>
        <div class="flex items-center mb-4">
          <img src="<?= base_url('assets/logo.png'); ?>" alt="Logo" class="h-10 mr-3">
          <span class="text-xl font-bold gradient-text">Darul Mu'min</span>
        </div>
        <p class="text-gray-400 text-sm mb-4">
          Pondok Pesantren Darul Mu'min merupakan lembaga pendidikan Islam yang berkomitmen membina generasi berakhlak, berilmu, dan mandiri.
        </p>
        <div class="flex space-x-4">
          <a href="#" class="text-gray-400 hover:text-white transition duration-300">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="#" class="text-gray-400 hover:text-white transition duration-300">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="#" class="text-gray-400 hover:text-white transition duration-300">
            <i class="fab fa-youtube"></i>
          </a>
          <a href="#" class="text-gray-400 hover:text-white transition duration-300">
            <i class="fab fa-whatsapp"></i>
          </a>
        </div>
      </div>
      
      <div>
        <h3 class="text-lg font-semibold mb-4">Link Cepat</h3>
        <ul class="space-y-2">
          <li><a href="<?= base_url('profil'); ?>" class="text-gray-400 hover:text-white transition duration-300">Profil Pesantren</a></li>
          <li><a href="<?= base_url('program_l'); ?>" class="text-gray-400 hover:text-white transition duration-300">Program Pendidikan</a></li>
          <li><a href="<?= base_url('alur'); ?>" class="text-gray-400 hover:text-white transition duration-300">Alur Pendaftaran</a></li>
          <li><a href="<?= base_url('galeri'); ?>" class="text-gray-400 hover:text-white transition duration-300">Galeri Kegiatan</a></li>
          <li><a href="<?= base_url('kontak'); ?>" class="text-gray-400 hover:text-white transition duration-300">Hubungi Kami</a></li>
        </ul>
      </div>
      
      <div>
        <h3 class="text-lg font-semibold mb-4">Program</h3>
        <ul class="space-y-2">
          <li><a href="<?= base_url('program_l'); ?>" class="text-gray-400 hover:text-white transition duration-300">Program KBM</a></li>
          <li><a href="<?= base_url('ekskul'); ?>" class="text-gray-400 hover:text-white transition duration-300">Ekstrakurikuler</a></li>
          <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Tahfidz Al-Qur'an</a></li>
          <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Kajian Kitab Kuning</a></li>
          <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Bahasa Arab & Inggris</a></li>
        </ul>
      </div>
      
      <div>
        <h3 class="text-lg font-semibold mb-4">Kontak Kami</h3>
        <ul class="space-y-3">
          <li class="flex items-start">
            <i class="fas fa-map-marker-alt text-blue-400 mt-1 mr-3"></i>
            <span class="text-gray-400">Jl. Seroja Gg. Pemuda Pancasila, Dk. Kesaden, Desa Ujungrusi RT 38 RW 03, Kecamatan Adiwerna, Kabupaten Tegal, Jawa Tengah</span>
          </li>
          <li class="flex items-center">
            <i class="fas fa-phone-alt text-blue-400 mr-3"></i>
            <a href="tel:085184616366" class="text-gray-400 hover:text-white transition duration-300">0851-8461-6366</a>
          </li>
          <li class="flex items-center">
            <i class="fab fa-whatsapp text-blue-400 mr-3"></i>
            <a href="https://wa.me/6285184616366" class="text-gray-400 hover:text-white transition duration-300" target="_blank">WhatsApp</a>
          </li>
          <li class="flex items-center">
            <i class="fas fa-envelope text-blue-400 mr-3"></i>
            <a href="mailto:darulmumin4@gmail.com" class="text-gray-400 hover:text-white transition duration-300">darulmumin4@gmail.com</a>
          </li>
        </ul>
      </div>
    </div>
    
    <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-500 text-sm">
      <p>&copy; 2025 Pondok Pesantren Darul Mu'min. All rights reserved.</p>
    </div>
  </div>
</footer>

<button id="back-to-top" class="fixed bottom-8 right-8 bg-blue-600 text-white p-3 rounded-full shadow-lg opacity-0 invisible transition-all duration-300">
  <i class="fas fa-arrow-up"></i>
</button>

<script>
  const backToTopButton = document.getElementById('back-to-top');
  
  window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
      backToTopButton.classList.remove('opacity-0', 'invisible');
      backToTopButton.classList.add('opacity-100', 'visible');
    } else {
      backToTopButton.classList.remove('opacity-100', 'visible');
      backToTopButton.classList.add('opacity-0', 'invisible');
    }
  });
  
  backToTopButton.addEventListener('click', () => {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });
</script>