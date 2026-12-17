<?php
ob_start();
require_once '../config.php';
cek_login('warga', '../login.php');
$db = new Database();

$p = $_GET['page'] ?? '';

$base = '../';
$judul = 'Si Desa | Warga';
$namaUser = $_SESSION['nama'];
$roleLabel = 'Warga Desa';
$pendudukId = (int) ($_SESSION['penduduk_id'] ?? 0);

$menu = [
    '' => ['Beranda', 'bi-house'],
    'ajukan-surat' => ['Ajukan Surat', 'bi-envelope-plus'],
    'riwayat-surat' => ['Riwayat Surat', 'bi-clock-history'],
    'pengaduan' => ['Pengaduan', 'bi-chat-left-text'],
    'pengumuman' => ['Pengumuman', 'bi-megaphone'],
];
$menuAkun = [
    'ganti-password' => ['Ganti Password', 'bi-key'],
];
$aktif = $p;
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
              <?php foreach ($menu as $page => $m) { ?>
                <li class="nav-item">
                  <a href="./<?= $page === '' ? '' : '?page=' . $page ?>" class="nav-link <?= $aktif === $page ? 'active' : '' ?>">
                    <i class="nav-icon bi <?= $m[1] ?>"></i>
                    <p><?= $m[0] ?></p>
                  </a>
                </li>
              <?php } ?>
              <li class="nav-header">AKUN</li>
              <?php foreach ($menuAkun as $page => $m) { ?>
                <li class="nav-item">
                  <a href="./?page=<?= $page ?>" class="nav-link <?= $aktif === $page ? 'active' : '' ?>">
                    <i class="nav-icon bi <?= $m[1] ?>"></i>
                    <p><?= $m[0] ?></p>
                  </a>
                </li>
              <?php } ?>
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
