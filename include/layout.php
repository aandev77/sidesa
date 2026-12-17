<?php
/* Kerangka halaman, logo, dan tema */

/* ---------- Kerangka halaman bersama (dulu inc/head, navbar, footer, scripts) ---------- */

// isi <head>. Set $base ('' atau '../') dan $judul sebelum dipanggil.
// $panel = true untuk halaman admin/warga (memuat tema panel), false untuk login/daftar.
function layout_head($panel = false)
{
    global $base, $judul;
    ?>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title><?= h($judul) ?></title>

    <?php theme_init_script(); ?>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#0d1117" />
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="<?= $base ?>assets/css/adminlte.css" as="style" />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="<?= $base ?>assets/css/adminlte.css" />
    <?php if ($panel) { ?>
    <link rel="stylesheet" href="<?= $base ?>assets/css/sidesa-admin.css?v=<?= (int) @filemtime(dirname(__DIR__) . '/assets/css/sidesa-admin.css') ?>" />
    <?php } ?>
<?php
}

// navbar atas panel admin/warga. Butuh $base, $namaUser, $roleLabel.
function layout_navbar()
{
    global $base, $namaUser, $roleLabel;
    $fotoUser = foto_url((int) ($_SESSION['uid'] ?? 0), $base);
    ?>
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
                <i class="bi bi-list"></i>
              </a>
            </li>
          </ul>

          <ul class="navbar-nav ms-auto">
            <li class="nav-item d-flex align-items-center me-2"><?= theme_toggle() ?></li>

            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img src="<?= h($fotoUser) ?>" class="user-image rounded-circle shadow" style="object-fit:cover" alt="<?= h($namaUser) ?>" />
                <span class="d-none d-xl-inline"><?= h($namaUser) ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <li class="user-header text-bg-secondary">
                  <img src="<?= h($fotoUser) ?>" class="rounded-circle shadow" style="width:90px;height:90px;object-fit:cover" alt="<?= h($namaUser) ?>" />
                  <p>
                    <?= h($namaUser) ?>
                    <small><?= h($roleLabel) ?></small>
                  </p>
                </li>
                <li class="user-footer d-flex gap-2">
                  <a href="./?page=ganti-password" class="btn btn-sm btn-outline-secondary">Password</a>
                  <a href="<?= $base ?>logout.php" class="btn btn-sm btn-outline-danger ms-auto">Keluar</a>
                </li>
              </ul>
            </li>
            <!--end::User Menu Dropdown-->
          </ul>
        </div>
      </nav>
<?php
}

// footer panel.
function layout_footer()
{
    ?>
      <footer class="app-footer">
        <strong>Sistem Informasi Desa</strong>
      </footer>
<?php
}

// script bersama di akhir <body>. Set $base sebelum dipanggil.
function layout_scripts()
{
    global $base;
    ?>
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <script src="<?= $base ?>assets/js/adminlte.js"></script>
    <?php theme_toggle_script(); ?>
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        const isMobile = window.innerWidth <= 992;
        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
<?php
}

// logo teks Si Desa ("Si" putih, "Desa" biru). Dipakai di halaman awal, login, daftar, dan sidebar.
function logo_sidesa($kelas = '')
{
    return '<span class="sd-logo ' . h($kelas) . '"><span class="sd-si">Si</span> <span class="sd-desa">Desa</span></span>';
}

// ---------- Tema terang/gelap (gaya GitHub) ----------
// disimpan di localStorage 'lte-theme' (sama dengan AdminLTE), dipakai halaman awal, login, daftar, dan panel
function theme_init_script()
{
    ?>
    <script>
      (function () {
        var t = null;
        try { t = localStorage.getItem('lte-theme'); } catch (e) {}
        if (t !== 'dark' && t !== 'light') {
          t = (window.matchMedia && matchMedia('(prefers-color-scheme: light)').matches) ? 'light' : 'dark';
        }
        document.documentElement.setAttribute('data-bs-theme', t);
        document.documentElement.style.colorScheme = t;
      })();
    </script>
<?php
}

// tombol bulan/matahari untuk ganti tema. $kelas = kelas CSS tambahan
function theme_toggle($kelas = 'theme-toggle')
{
    return '<button type="button" class="' . h($kelas) . '" data-theme-toggle aria-label="Ganti tema terang/gelap" title="Ganti tema">'
        . '<svg class="ic-moon" viewBox="0 0 16 16" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M9.598 1.591a.75.75 0 0 1 .785-.175 7 7 0 1 1-8.967 8.967.75.75 0 0 1 .961-.96 5.5 5.5 0 0 0 7.046-7.046.75.75 0 0 1 .175-.786Zm1.616 1.945a7 7 0 0 1-7.678 7.678 5.5 5.5 0 1 0 7.678-7.678Z"/></svg>'
        . '<svg class="ic-sun" viewBox="0 0 16 16" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M8 12a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm0-1.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Zm5.657-8.157a.75.75 0 0 1 0 1.061l-1.061 1.06a.749.749 0 0 1-1.275-.326.749.749 0 0 1 .215-.734l1.06-1.06a.75.75 0 0 1 1.06 0Zm-9.193 9.193a.75.75 0 0 1 0 1.06l-1.06 1.061a.75.75 0 1 1-1.061-1.06l1.06-1.061a.75.75 0 0 1 1.061 0ZM8 0a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-1.5 0V.75A.75.75 0 0 1 8 0ZM3 8a.75.75 0 0 1-.75.75H.75a.75.75 0 0 1 0-1.5h1.5A.75.75 0 0 1 3 8Zm13 0a.75.75 0 0 1-.75.75h-1.5a.75.75 0 0 1 0-1.5h1.5A.75.75 0 0 1 16 8Zm-8 5a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-1.5 0v-1.5A.75.75 0 0 1 8 13Zm3.536-1.464a.75.75 0 0 1 1.06 0l1.061 1.06a.75.75 0 0 1-1.06 1.061l-1.061-1.06a.75.75 0 0 1 0-1.061ZM2.343 2.343a.75.75 0 0 1 1.061 0l1.06 1.061a.751.751 0 0 1-.018 1.042.751.751 0 0 1-1.042.018l-1.06-1.06a.75.75 0 0 1 0-1.06Z"/></svg>'
        . '</button>';
}

// handler tombol tema; letakkan di akhir <body>
function theme_toggle_script()
{
    ?>
    <script>
      document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
          document.documentElement.setAttribute('data-bs-theme', next);
          document.documentElement.style.colorScheme = next;
          try { localStorage.setItem('lte-theme', next); } catch (e) {}
        });
      });
    </script>
<?php
}

// header judul + breadcrumb. Dipakai semua halaman panel (termasuk dashboard).
function page_header($judul)
{
    ?>
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0"><?= h($judul) ?></h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page"><?= h($judul) ?></li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <?php flash_show(); ?>
<?php
}

function page_footer()
{
    ?>
    </div>
  </div>
</main>
<?php
}

// kerangka halaman berisi satu card, dipakai admin & warga
function page_start($judul, $cardTitle = '')
{
    page_header($judul);
    ?>
      <div class="row">
        <div class="col-12">
          <div class="card">
            <?php if ($cardTitle !== '') { ?>
            <div class="card-header">
              <h3 class="card-title"><?= h($cardTitle) ?></h3>
            </div>
            <?php } ?>
            <div class="card-body">
<?php
}

function page_end()
{
    ?>
            </div>
          </div>
        </div>
      </div>
<?php
    page_footer();
}
