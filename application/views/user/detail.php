<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="container mx-auto px-4 py-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Detail Pengguna</h1>
            <p class="mt-2 text-gray-600">Informasi lengkap tentang <?= $user['nama_lengkap'] ?></p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="<?= base_url('user') ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar
            </a>
        </div>
    </div>

    <!-- User Profile Section -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6">
            <div class="flex flex-col md:flex-row">
                <!-- Profile Picture -->
                <div class="md:w-1/4 flex justify-center mb-6 md:mb-0">
                    <div class="h-40 w-40 rounded-full overflow-hidden border-4 border-white shadow-lg">
                        <?php if ($user['foto_profil']): ?>
                            <img class="h-full w-full object-cover" src="<?= base_url('uploads/profiles/'.$user['foto_profil']) ?>" alt="Foto Profil">
                        <?php else: ?>
                            <svg class="h-full w-full text-gray-300 bg-gray-100" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- User Details -->
                <div class="md:w-3/4 md:pl-8">
                    <div class="flex items-center mb-4">
                        <h2 class="text-2xl font-bold text-gray-800"><?= $user['nama_lengkap'] ?></h2>
                        <span class="ml-3 px-3 py-1 text-xs font-semibold rounded-full <?= $user['status'] === 'Aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                            <?= $user['status'] ?>
                        </span>
                    </div>

                    <?php 
                        $roleColors = [
                            'Administrator' => 'bg-blue-100 text-blue-800',
                            'Wali Santri' => 'bg-purple-100 text-purple-800',
                            'Pengajar' => 'bg-green-100 text-green-800',
                            'Pimpinan' => 'bg-yellow-100 text-yellow-800'
                        ];
                        $color = $roleColors[$user['role']] ?? 'bg-gray-100 text-gray-800';
                    ?>
                    <p class="mb-6 text-sm text-gray-600">
                        <span class="px-2 py-1 rounded-md <?= $color ?>"><?= $user['role'] ?></span>
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-2">Informasi Dasar</h3>
                            <div class="space-y-2">
                                <div>
                                    <p class="text-xs text-gray-500">Username</p>
                                    <p class="text-sm font-medium text-gray-900"><?= $user['username'] ?></p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Email</p>
                                    <p class="text-sm font-medium text-gray-900"><?= $user['email'] ?></p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Terdaftar Pada</p>
                                    <p class="text-sm font-medium text-gray-900"><?= date('d F Y H:i', strtotime($user['created_at'])) ?></p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-2">Aktivitas Terakhir</h3>
                            <div class="space-y-2">
                                <div>
                                    <p class="text-xs text-gray-500">Terakhir Login</p>
                                    <p class="text-sm font-medium text-gray-900"><?= $user['last_login'] ? date('d F Y H:i', strtotime($user['last_login'])) : 'Belum pernah login' ?></p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Diperbarui Pada</p>
                                    <p class="text-sm font-medium text-gray-900"><?= date('d F Y H:i', strtotime($user['updated_at'])) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <div class="flex justify-end space-x-3">
                            <a href="<?= base_url('user/edit/'.$user['id']) ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit Profil
                            </a>
                            <a href="<?= base_url('user/delete/'.$user['id']) ?>" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Hapus Pengguna
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>