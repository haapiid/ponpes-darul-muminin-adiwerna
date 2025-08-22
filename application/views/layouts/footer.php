</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
	document.getElementById('notifBtn').addEventListener('click', function () {
		const dropdown = document.getElementById('notifDropdown');
		dropdown.classList.toggle('hidden');
	});

	<?php if ($this->session->flashdata('success')): ?>
		Swal.fire({
			icon: 'success',
			title: 'Berhasil',
			text: '<?= $this->session->flashdata('success') ?>'
		});
	<?php endif; ?>

	<?php if ($this->session->flashdata('error')): ?>
		Swal.fire({
			icon: 'error',
			title: 'Gagal',
			text: '<?= $this->session->flashdata('error') ?>'
		});
	<?php endif; ?>
</script>

<script>
	document.addEventListener('DOMContentLoaded', function () {
		const tabs = document.querySelectorAll('#navigationTab a');
		const tabContents = document.querySelectorAll('.tab-content');

		document.querySelector('#daftar-kamar').classList.remove('hidden');

		tabs.forEach(tab => {
			tab.addEventListener('click', (e) => {
				e.preventDefault();

				tabs.forEach(t => {
					t.classList.remove('border-primary', 'text-primary');
					t.classList.add('border-transparent', 'text-gray-500');
				});
				tab.classList.add('border-primary', 'text-primary');
				tab.classList.remove('border-transparent', 'text-gray-500');

				tabContents.forEach(content => {
					content.classList.add('hidden');
				});

				const tabId = tab.getAttribute('data-tab');
				document.getElementById(tabId).classList.remove('hidden');
			});
		});
	});
</script>
</body>

</html>