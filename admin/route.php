<?php
$p = $_GET['page'] ?? '';

switch ($p) {
    case 'pengumuman': require_once 'pengumuman.php'; break;
    case 'tambah-pengumuman': require_once 'form-pengumuman.php'; break;
    case 'edit-pengumuman': require_once 'form-pengumuman.php'; break;
    case 'hapus-pengumuman': require_once 'del-pengumuman.php'; break;

    case 'penduduk': require_once 'penduduk.php'; break;
    case 'tambah-penduduk': require_once 'form-penduduk.php'; break;
    case 'edit-penduduk': require_once 'form-penduduk.php'; break;
    case 'hapus-penduduk': require_once 'del-penduduk.php'; break;

    case 'pengaduan': require_once 'pengaduan.php'; break;
    case 'detail-pengaduan': require_once 'detail-pengaduan.php'; break;
    case 'hapus-pengaduan': require_once 'del-pengaduan.php'; break;

    case 'log-aktivitas': require_once 'log-aktivitas.php'; break;

    case 'akun-warga': require_once 'akun-warga.php'; break;
    case 'hapus-akun': require_once 'del-akun.php'; break;

    case 'surat': require_once 'surat.php'; break;
    case 'detail-surat': require_once 'detail-surat.php'; break;
    case 'hapus-surat': require_once 'del-surat.php'; break;

    case 'ganti-password': halaman_ganti_password(); break;

    default:
        require_once 'dashboard.php';
        break;
}
