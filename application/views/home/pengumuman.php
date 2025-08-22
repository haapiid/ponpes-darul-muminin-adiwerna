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
            <span class="ml-1 text-sm font-medium text-primary md:ml-2">Pengumuman</span>
          </div>
        </li>
      </ol>
    </nav>

    <!-- Header Section -->
    <div class="text-center mb-12" >
      <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
        <i class="fas fa-bullhorn text-primary mr-2"></i> Pengumuman
      </h2>
      <p class="text-lg text-gray-600 max-w-3xl mx-auto">
        Informasi resmi dan terbaru dari Pondok Pesantren Darul Mu'min
      </p>
    </div>

    <!-- Announcement List -->
    <div class="max-w-4xl mx-auto" >
      <?php 
      // Dummy announcements data
      $pengumuman = [
        [
          'id_pengumuman' => 1,
          'judul' => 'Penerimaan Santri Baru Tahun 2025',
          'tanggal' => '2025-01-15',
          'isi' => 'Pendaftaran santri baru tahun ajaran 2025/2026 akan dibuka mulai tanggal 1 Februari 2025. Persiapkan dokumen yang diperlukan.',
          'gambar' => 'ulumul.jpg'
        ],
        [
          'id_pengumuman' => 2,
          'judul' => 'Jadwal Tes Masuk Gelombang 1',
          'tanggal' => '2025-01-20',
          'isi' => 'Tes masuk gelombang 1 akan dilaksanakan pada tanggal 15 Maret 2025. Peserta diharapkan hadir 30 menit sebelum jadwal tes.',
          'gambar' => 'ulumul.jpg'
        ],
        [
          'id_pengumuman' => 3,
          'judul' => 'Beasiswa Untuk Santri Berprestasi',
          'tanggal' => '2025-01-25',
          'isi' => 'Program beasiswa untuk santri berprestasi tahun 2025 akan dibuka mulai bulan April. Persyaratan dapat dilihat di sekretariat.',
          'gambar' => 'ulumul.jpg'
        ]
      ];
      
      foreach ($pengumuman as $p): ?>
      <div class="bg-white rounded-xl shadow-md overflow-hidden mb-6 group hover:shadow-lg transition-shadow duration-300">
        <a href="<?= base_url('pengumuman/detail/' . $p['id_pengumuman']); ?>" class="block md:flex">
          <div class="md:w-1/3">
            <img src="<?= base_url('assets/' . $p['gambar']); ?>" alt="<?= $p['judul']; ?>" class="w-full h-48 md:h-full object-cover">
          </div>
          <div class="p-6 md:w-2/3">
            <div class="flex justify-between items-start mb-2">
              <h3 class="text-xl font-bold text-gray-800 group-hover:text-primary transition-colors"><?= $p['judul']; ?></h3>
              <span class="text-sm text-gray-500 whitespace-nowrap ml-4">
                <i class="far fa-calendar-alt mr-1"></i> <?= date('d M Y', strtotime($p['tanggal'])); ?>
              </span>
            </div>
            <p class="text-gray-600 mb-4"><?= character_limiter(strip_tags($p['isi']), 120); ?></p>
            <div class="text-primary font-medium flex items-center">
              <span>Selengkapnya</span>
              <i class="fas fa-arrow-right ml-2 transition-transform group-hover:translate-x-1"></i>
            </div>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
    
    <!-- Pagination -->
    <div class="flex justify-center mt-8" >
      <nav class="inline-flex rounded-md shadow">
        <a href="#" class="px-3 py-2 rounded-l-md border border-gray-300 bg-white text-gray-500 hover:bg-gray-50">
          <i class="fas fa-chevron-left"></i>
        </a>
        <a href="#" class="px-3 py-2 border-t border-b border-gray-300 bg-white text-primary font-medium">1</a>
        <a href="#" class="px-3 py-2 border border-gray-300 bg-white text-gray-500 hover:bg-gray-50">2</a>
        <a href="#" class="px-3 py-2 border border-gray-300 bg-white text-gray-500 hover:bg-gray-50">3</a>
        <a href="#" class="px-3 py-2 rounded-r-md border border-gray-300 bg-white text-gray-500 hover:bg-gray-50">
          <i class="fas fa-chevron-right"></i>
        </a>
      </nav>
    </div>
  </div>
</section>
