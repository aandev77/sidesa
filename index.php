<?php
require_once 'config.php';

$sudahLogin = isset($_SESSION['login']);
$panel = isset($_SESSION['admin']) ? './admin' : (isset($_SESSION['warga']) ? './warga' : '');

$base = '';
$judul = 'Si Desa';
?>
<!doctype html>
<html lang="id" data-lte-color-mode="off">
<head>
  <?php layout_head(); ?>

  <link rel="stylesheet" href="assets/css/base.css?v=<?= filemtime(__DIR__ . '/assets/css/base.css') ?>">
  <link rel="stylesheet" href="assets/css/index.css?v=<?= filemtime(__DIR__ . '/assets/css/index.css') ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
</head>

<body class="auth-page landing">

  <header class="auth-top">
    <a href="./" class="auth-mini" aria-label="Si Desa - Beranda">
      <?= logo_sidesa() ?>
    </a>

    <?= theme_toggle() ?>
  </header>

  <main class="landing-main">
    <h1 class="landing-logo"><?= logo_sidesa() ?></h1>

    <p class="landing-tag">SISTEM INFORMASI DESA</p>

    <p class="landing-desc">
      Layanan surat, data penduduk, dan pengumuman desa dalam satu tempat.
    </p>

    <?php if ($sudahLogin && $panel) { ?>
      <a href="<?= h($panel) ?>" class="btn-signin">Buka dashboard</a>
    <?php } else { ?>
      <a href="login.php" class="btn-signin">Sign in</a>
    <?php } ?>
  </main>

  <p class="foot-note">
    Don't have an account?
    <a href="register.php">Sign up</a>
  </p>

  <?php theme_toggle_script(); ?>

</body>
</html>
