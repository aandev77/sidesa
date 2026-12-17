<?php
ob_start(); // supaya redirect() masih bisa dipakai di dalam halaman
require_once '../config.php';
cek_login('admin', '../login.php');
$db = new Database();
require_once '../include/util.php';

$p = $_GET['page'] ?? '';

// halaman cetak tampil tanpa layout panel
if ($p == 'cetak-surat') {
    require_once 'cetak-surat.php';
    exit;
}

$base = '../';
$judul = 'Si Desa | Admin';
$namaUser = $_SESSION['nama'];
$roleLabel = 'Perangkat Desa';

// menu sidebar: halaman => [label, ikon] atau [label, ikon, [submenu halaman => [label, ikon]]]
$menu = [
    '' => ['Dashboard', 'bi-speedometer2'],
    'pengumuman' => ['Pengumuman', 'bi-megaphone'],
    'penduduk' => ['Data Penduduk', 'bi-people'],
    'layanan' => ['Layanan', 'bi-headset', [
        'surat' => ['Permohonan Surat', 'bi-envelope-paper'],
        'pengaduan' => ['Pengaduan Warga', 'bi-chat-left-text'],
    ]],
    'akun-warga' => ['Akun Warga', 'bi-person-lock'],
];
// menu akun
$menuAkun = [
    'ganti-password' => ['Ganti Password', 'bi-key'],
    'log-aktivitas' => ['Log Aktivitas', 'bi-clock-history'],
];
// halaman form ikut menyalakan menu induknya
$induk = [
    'tambah-pengumuman' => 'pengumuman', 'edit-pengumuman' => 'pengumuman', 'hapus-pengumuman' => 'pengumuman',
    'tambah-penduduk' => 'penduduk', 'edit-penduduk' => 'penduduk', 'hapus-penduduk' => 'penduduk',
    'detail-surat' => 'surat', 'hapus-surat' => 'surat',
    'detail-pengaduan' => 'pengaduan', 'hapus-pengaduan' => 'pengaduan',
    'hapus-akun' => 'akun-warga',
];
$aktif = $induk[$p] ?? $p;

// satu item menu; submenu (jika ada) terbuka otomatis bila salah satu anaknya aktif
function sidebar_item($page, $m, $aktif)
{
    $adaSub = isset($m[2]);
    $anakAktif = $adaSub && isset($m[2][$aktif]);
    $href = $adaSub ? '#' : './' . ($page === '' ? '' : '?page=' . $page);
    ?>
    <li class="nav-item<?= $anakAktif ? ' menu-open' : '' ?>">
      <a href="<?= $href ?>" class="nav-link <?= (!$adaSub && $aktif === $page) || $anakAktif ? 'active' : '' ?>">
        <i class="nav-icon bi <?= $m[1] ?>"></i>
        <p><?= $m[0] ?><?php if ($adaSub) { ?> <i class="nav-arrow bi bi-chevron-right"></i><?php } ?></p>
      </a>
      <?php if ($adaSub) { ?>
      <ul class="nav nav-treeview">
        <?php foreach ($m[2] as $sp => $sm) { ?>
          <li class="nav-item">
            <a href="./?page=<?= $sp ?>" class="nav-link <?= $aktif === $sp ? 'active' : '' ?>">
              <i class="nav-icon bi <?= $sm[1] ?>"></i>
              <p><?= $sm[0] ?></p>
            </a>
          </li>
        <?php } ?>
      </ul>
      <?php } ?>
    </li>
<?php
}
?>
<!doctype html>
<html lang="id">
  <head>
    <?php layout_head(true); ?>
  </head>
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
      <?php layout_navbar(); ?>

      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand" style="padding: .35rem .75rem;">
          <a href="./" class="brand-link sd-brand" aria-label="Si Desa - Beranda"><?= logo_sidesa() ?></a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main navigation">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
              <?php foreach ($menu as $page => $m) { sidebar_item($page, $m, $aktif); } ?>
              <li class="nav-header">AKUN</li>
              <?php foreach ($menuAkun as $page => $m) { sidebar_item($page, $m, $aktif); } ?>
            </ul>
            <div class="p-3 mt-3 border-top border-secondary border-opacity-25">
            </div>
          </nav>
        </div>
      </aside>

      <?php require_once 'route.php'; ?>

      <?php layout_footer(); ?>
    </div>
    <?php layout_scripts(); ?>
  </body>
</html>
