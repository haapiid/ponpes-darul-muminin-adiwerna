<?php
defined('BASEPATH') or exit('No direct script access allowed');

$route['default_controller'] = 'home';
$route['profil'] = 'home/profil';
$route['sejarah'] = 'home/sejarah';
$route['visi_misi'] = 'home/visi_misi';
$route['struktur'] = 'home/struktur';
$route['kegiatan'] = 'home/kegiatan';
$route['detail_kegiatan/(:num)'] = 'home/detail_kegiatan/$1';
$route['alur'] = 'home/alur';
$route['galeri'] = 'home/galeri';
$route['pengumuman_agenda'] = 'home/agenda';
$route['detail_agenda/(:num)'] = 'home/detail_agenda/$1';
$route['informasi'] = 'home/informasi';
$route['kontak'] = 'home/kontak';

$route['login'] = 'auth/login';
$route['register'] = 'auth/register';
$route['logout'] = 'auth/logout';

$route['administrator'] = 'dashboard';
$route['pengajar'] = 'dashboard';
$route['wali_santri'] = 'dashboard';
$route['pimpinan'] = 'dashboard';

$route['administrator/pendaftaran'] = 'pendaftaran';
$route['administrator/pendaftaran/tambah'] = 'pendaftaran/tambah';

$route['administrator/santri'] = 'santri';
$route['administrator/santri/tambah'] = 'santri/tambah';

$route['wali_santri/santri'] = 'santri';

$route['pengajar/santri'] = 'santri';

$route['administrator/kegiatan'] = 'kegiatan';

$route['administrator/program'] = 'program';
$route['administrator/program/tambah'] = 'program/tambah';

$route['administrator/akademik'] = 'akademik';
$route['administrator/akademik/tambah'] = 'akademik/tambah';

$route['pengajar/akademik'] = 'akademik';

$route['administrator/informasi'] = 'informasi';

$route['administrator/asrama'] = 'asrama';
$route['administrator/asrama/tambah-asrama'] = 'asrama/tambah_asrama';
$route['administrator/asrama/tambah-kamar'] = 'asrama/tambah_kamar';

$route['administrator/pembayaran'] = 'pembayaran';
$route['administrator/pembayaran/tambah'] = 'pembayaran/tambah';

$route['administrator/user'] = 'user';
$route['administrator/user/tambah'] = 'user/tambah';

$route['pendaftaran/formulir'] = 'pendaftaran/formulir';
$route['pendaftaran/proses'] = 'pendaftaran/proses';
$route['pendaftaran/success'] = 'pendaftaran/success';

$route['profile'] = 'profile';
$route['profile/update'] = 'profile/update';

$route['administrator/tagihan_saya'] = 'TagihanSaya';
$route['administrator/tagihan_saya/bayar/(:num)'] = 'TagihanSaya/bayar/$1';
$route['administrator/tagihan_saya/proses_bayar'] = 'TagihanSaya/proses_bayar';

$route['wali_santri/tagihan_saya'] = 'TagihanSaya';
$route['wali_santri/tagihan_saya/bayar/(:num)'] = 'TagihanSaya/bayar/$1';
$route['wali_santri/tagihan_saya/proses_bayar'] = 'TagihanSaya/proses_bayar';

$route['administrator/validasi_pembayaran/approve/(:num)/(:any)'] = 'ValidasiPembayaran/approve/$1/$2';
$route['administrator/validasi_pembayaran/reject/(:num)/(:any)'] = 'ValidasiPembayaran/reject/$1/$2';

$route['administrator/galeri'] = 'galeri';
$route['administrator/galeri/tambah'] = 'galeri/tambah';
$route['administrator/galeri/edit/(:num)'] = 'galeri/edit/$1';
$route['administrator/galeri/hapus/(:num)'] = 'galeri/hapus/$1';
$route['administrator/galeri/lihat/(:num)'] = 'galeri/lihat/$1';

$route['administrator/struktur'] = 'struktur';
$route['administrator/struktur/tambah'] = 'struktur/tambah';
$route['administrator/struktur/edit/(:num)'] = 'struktur/edit/$1';
$route['administrator/struktur/hapus/(:num)'] = 'struktur/hapus/$1';
$route['administrator/struktur/lihat/(:num)'] = 'struktur/lihat/$1';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
