<section class="bg-gradient-to-b from-blue-50 to-white py-16">
  <div class="container px-4 mx-auto">
    <!-- Breadcrumb -->
    <nav class="flex mb-8" aria-label="Breadcrumb">
      <ol class="inline-flex items-center space-x-1 md:space-x-2">
        <li class="inline-flex items-center">
          <a href="<?= base_url(); ?>"
            class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-primary">
            <i class="fas fa-home mr-2"></i> Home
          </a>
        </li>
        <li>
          <div class="flex items-center">
            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
            <a href="<?= base_url('profil'); ?>"
              class="ml-1 text-sm font-medium text-gray-600 hover:text-primary md:ml-2">Profil</a>
          </div>
        </li>
        <li aria-current="page">
          <div class="flex items-center">
            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
            <span class="ml-1 text-sm font-medium text-primary md:ml-2">Struktur Organisasi</span>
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
            <a href="<?= base_url('home/sejarah'); ?>"
              class="block py-3 px-4 mb-2 rounded-lg hover:bg-blue-50 text-gray-700 hover:text-primary transition-colors">
              <i class="fas fa-history mr-2"></i> Sejarah Singkat
            </a>
            <a href="<?= base_url('home/visi_misi'); ?>"
              class="block py-3 px-4 mb-2 rounded-lg hover:bg-blue-50 text-gray-700 hover:text-primary transition-colors">
              <i class="fas fa-bullseye mr-2"></i> Visi & Misi
            </a>
            <a href="<?= base_url('home/struktur'); ?>"
              class="block py-3 px-4 rounded-lg bg-blue-50 text-primary font-medium">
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
              Struktur <span class="text-primary">Organisasi</span>
            </h2>
            <div class="mb-12">
              <h3 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-users mr-3 text-primary"></i> Pengurus Inti
              </h3>
              <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($strukturs as $struktur): ?>
                  <div
                    class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300 group">
                    <div class="relative overflow-hidden h-48">
                      <?php if ($struktur['foto']): ?>
                        <img src="<?= base_url('uploads/struktur/' . $struktur['foto']); ?>" alt="<?= $struktur['nama']; ?>"
                          class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                      <?php else: ?>
                        <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                          <i class="fas fa-user text-4xl text-gray-400"></i>
                        </div>
                      <?php endif; ?>
                      <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    </div>
                    <div class="p-4 text-center">
                      <h4 class="font-bold text-gray-800 mb-1"><?= $struktur['nama']; ?></h4>
                      <p class="text-sm text-primary font-medium"><?= $struktur['jabatan']; ?></p>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Organizational Chart -->
            <div>
              <h3 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-project-diagram mr-3 text-primary"></i> Bagan Struktur Organisasi
              </h3>
              <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-inner">
                <img src="<?= base_url('assets/bagan_struktur.png'); ?>"
                  alt="Struktur Organisasi Pondok Pesantren Darul Mu'min" class="w-full h-auto rounded-lg">
              </div>
              <p class="mt-4 text-sm text-gray-500 italic">
                *Struktur organisasi dapat berubah sesuai dengan kebutuhan dan kebijakan pondok.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>