<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= $title ?? '' ?> - Ponpes Darul Mu'min</title>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
		rel="stylesheet">
	<script src="https://cdn.tailwindcss.com"></script>
	<script>
		tailwind.config = {
			theme: {
				extend: {
					colors: {
						primary: '#6d8b74',       // Hijau sage
						secondary: '#5f7161',     // Hijau gelap soft
						accent: '#d0b8a8',       // Beige warm
						lightblue: '#7d9d9c',     // Biru kehijauan soft
					},
					fontFamily: {
						poppins: ['Poppins', 'sans-serif'],
					},
				}
			}
		}
	</script>
	<style type="text/tailwindcss">
		@layer utilities {
			.sidebar-item {
				@apply flex items-center p-3 rounded-lg transition-all duration-300 hover:bg-primary/10 hover:text-primary;
			}
			.sidebar-item.active {
				@apply bg-primary/10 text-primary font-medium;
			}

			.sidebar-subitem {
				@apply block px-4 py-2 text-sm text-gray-700 rounded-md transition duration-200 hover:bg-primary/10 hover:text-primary;
			}

			.sidebar-subitem.active {
				@apply bg-primary/10 text-primary font-semibold;
			}

			.card {
				@apply bg-white rounded-xl shadow-md p-6 transition-all duration-300 hover:shadow-lg;
			}
		}
	</style>
</head>

<body class="font-poppins bg-gray-50 text-gray-800">
	<?php $this->load->view('components/header'); ?>
	<?php $this->load->view('components/sidebar'); ?>

	<div class="p-4 md:p-6 ml-0 md:ml-64 mt-16">
		<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>