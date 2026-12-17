<?php
$p = $_GET['page'] ?? '';

switch ($p) {
    case 'ajukan-surat': require_once 'ajukan-surat.php'; break;
    case 'riwayat-surat': require_once 'riwayat-surat.php'; break;
    case 'pengaduan': require_once 'pengaduan.php'; break;
    case 'pengumuman': require_once 'pengumuman.php'; break;

    case 'ganti-password': halaman_ganti_password(); break;

    default:
        require_once 'dashboard.php';
        break;
}
