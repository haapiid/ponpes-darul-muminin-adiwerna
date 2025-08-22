<section class="bg-gradient-to-b from-blue-50 to-white py-16">
	<div class="container px-4 mx-auto">
		<nav class="flex mb-8" aria-label="Breadcrumb">
			<ol class="inline-flex items-center space-x-1 md:space-x-2">
				<li class="inline-flex items-center">
					<a href="<?= base_url(); ?>"
						class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-primary">
						<i class="fas fa-home mr-2"></i> Home
					</a>
				</li>
				<li aria-current="page">
					<div class="flex items-center">
						<i class="fas fa-chevron-right text-gray-400 mx-2"></i>
						<span class="ml-1 text-sm font-medium text-primary md:ml-2">Galeri</span>
					</div>
				</li>
			</ol>
		</nav>

		<div class="text-center mb-12">
			<h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
				Galeri <span class="text-primary">Kegiatan</span>
			</h2>
			<p class="text-lg text-gray-600 max-w-3xl mx-auto">
				Dokumentasi berbagai aktivitas dan momen berharga di Pondok Pesantren Darul Mu'min
			</p>
		</div>

		<div id="gallery-container" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
			<?php foreach ($galeri as $foto): ?>
				<div
					class="group relative block overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 cursor-pointer"
					onclick="openImageModal('<?= base_url('uploads/galeri/' . $foto['gambar']); ?>', '<?= $foto['judul']; ?>')">
					<img src="<?= base_url('uploads/galeri/' . $foto['gambar']); ?>" alt="<?= $foto['judul']; ?>"
						class="w-full h-48 object-cover transform group-hover:scale-105 transition-transform duration-500">
					<div
						class="absolute inset-0 bg-black/30 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
						<div class="text-gray-600 text-center p-4">
							<h3 class="font-bold"><?= $foto['judul']; ?></h3>
							<button class="mt-2 bg-white text-primary px-3 py-1 rounded-full text-sm">
								<i class="fas fa-search-plus mr-1"></i> Lihat
							</button>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="text-center mt-12">
			<button id="load-more-btn" class="btn-outline" onclick="loadMoreGallery()">
				<i class="fas fa-plus mr-2"></i> Tampilkan Lebih Banyak
			</button>
			<div id="loading-indicator" class="hidden mt-4">
				<i class="fas fa-spinner fa-spin text-primary text-2xl"></i>
			</div>
		</div>
	</div>
</section>

<!-- Image Modal -->
<div id="imageModal" class="fixed z-50 inset-0 overflow-y-auto hidden">
	<div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
		<!-- Background overlay -->
		<div class="fixed inset-0 transition-opacity" aria-hidden="true">
			<div class="absolute inset-0 bg-gray-900 opacity-75"></div>
		</div>

		<!-- Modal content -->
		<div
			class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
			<div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
				<div class="sm:flex sm:items-start">
					<div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
						<h3 id="modalTitle" class="text-lg leading-6 font-medium text-gray-900 mb-4"></h3>
						<div class="mt-2">
							<img id="modalImage" src="" alt="" class="w-full h-auto max-h-[70vh] object-contain">
						</div>
					</div>
				</div>
			</div>
			<div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
				<button type="button" onclick="closeImageModal()"
					class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
					Tutup
				</button>
			</div>
		</div>
	</div>
</div>

<script>
	let currentPage = 1;
	const itemsPerPage = 8; // Sesuaikan dengan jumlah item per halaman

	function openImageModal(imageSrc, title) {
		document.getElementById('modalImage').src = imageSrc;
		document.getElementById('modalImage').alt = title;
		document.getElementById('modalTitle').textContent = title;
		document.getElementById('imageModal').classList.remove('hidden');
	}

	function closeImageModal() {
		document.getElementById('imageModal').classList.add('hidden');
	}

	function loadMoreGallery() {
		const loadMoreBtn = document.getElementById('load-more-btn');
		const loadingIndicator = document.getElementById('loading-indicator');
		const galleryContainer = document.getElementById('gallery-container');

		loadMoreBtn.disabled = true;
		loadingIndicator.classList.remove('hidden');

		currentPage++;

		fetch(`<?= base_url('galeri/load_more') ?>?page=${currentPage}`)
			.then(response => response.json())
			.then(data => {
				if (data.length > 0) {
					data.forEach(foto => {
						const galleryItem = document.createElement('div');
						galleryItem.className = 'group relative block overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 cursor-pointer';
						galleryItem.onclick = () => openImageModal(`<?= base_url('uploads/galeri/') ?>${foto.gambar}`, foto.judul);

						galleryItem.innerHTML = `
							<img src="<?= base_url('uploads/galeri/') ?>${foto.gambar}" alt="${foto.judul}"
								class="w-full h-48 object-cover transform group-hover:scale-105 transition-transform duration-500">
							<div class="absolute inset-0 bg-black/30 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
								<div class="text-gray-600 text-center p-4">
									<h3 class="font-bold">${foto.judul}</h3>
									<button class="mt-2 bg-white text-primary px-3 py-1 rounded-full text-sm">
										<i class="fas fa-search-plus mr-1"></i> Lihat
									</button>
								</div>
							</div>
						`;

						galleryContainer.appendChild(galleryItem);
					});

					if (data.length < itemsPerPage) {
						loadMoreBtn.style.display = 'none';
					}
				} else {
					loadMoreBtn.style.display = 'none';
				}
			})
			.catch(error => {
				console.error('Error:', error);
			})
			.finally(() => {
				loadMoreBtn.disabled = false;
				loadingIndicator.classList.add('hidden');
			});
	}

	// Close modal when clicking outside the image
	window.addEventListener('click', function (event) {
		const modal = document.getElementById('imageModal');
		if (event.target === modal) {
			closeImageModal();
		}
	});
</script>