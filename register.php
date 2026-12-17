<?php
require_once 'config.php';
$db = new Database();

$error = "";
if (isset($_POST['cdaftar'])) {
    csrf_check();
    $nik = trim($_POST['tnik'] ?? '');
    $user = trim($_POST['tuser'] ?? '');
    $pass = $_POST['tpass'] ?? '';
    $pass2 = $_POST['tpass2'] ?? '';

    $pen = $db->get("penduduk", ['nik' => $nik]);

    if (!$pen) {
        $error = "NIK not found in the village records. Please contact the village office.";
    } elseif (!preg_match('/^[A-Za-z0-9_]{4,20}$/', $user)) {
        $error = "Username must be 4-20 characters: letters, numbers, underscore.";
    } elseif (strlen($pass) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($pass !== $pass2) {
        $error = "Passwords do not match.";
    } elseif ($db->countWhere("users", ['penduduk_id' => $pen['id']]) > 0) {
        $error = "This NIK already has an account.";
    } elseif ($db->countWhere("users", ['user' => $user]) > 0) {
        $error = "Username is already taken.";
    } else {
        $db->insert("users", [
            'user' => $user,
            'pass' => password_hash($pass, PASSWORD_DEFAULT),
            'role' => 'warga',
            'penduduk_id' => $pen['id']
        ]);
        $uidBaru = (int) $db->lastId();
        foto_hapus($uidBaru);
        log_aktivitas('Daftar akun', 'Akun warga baru: ' . $user, ['id' => $uidBaru, 'nama' => $user, 'role' => 'warga']);
        flash("Account created. Please sign in.");
        redirect("./login.php");
    }
}

$base = '';
$judul = 'Si Desa - Sign up';
?>
<!doctype html>
<html lang="id" data-lte-color-mode="off">
<head>
  <?php layout_head(); ?>
  <link rel="stylesheet" href="assets/css/base.css?v=<?= filemtime(__DIR__ . '/assets/css/base.css') ?>">
  <link rel="stylesheet" href="assets/css/register.css?v=<?= filemtime(__DIR__ . '/assets/css/register.css') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
</head>
<body class="auth-page auth-simple">
  <header class="auth-top">
    <div>
      <a href="index.php" class="auth-back" title="Back to home" aria-label="Back to home">
        <i class="bi bi-box-arrow-right"></i>
      </a>
      <?= theme_toggle() ?>
    </div>
  </header>
  <main class="auth-box">
    <a href="./" class="auth-logo" aria-label="Si Desa"><?= logo_sidesa() ?></a>
    <p class="auth-lead">Create your account</p>

    <div class="auth-panel">
    <?php if ($error) { ?><p class="auth-error" role="alert"><?= h($error) ?></p><?php } ?>

    <form action="" method="post">
      <?= csrf_field() ?>
      <div class="auth-field">
        <label for="regNik">NIK</label>
        <input type="text" id="regNik" name="tnik" maxlength="16" inputmode="numeric" pattern="[0-9]{16}"
               title="NIK is 16 digits" placeholder="16 digits" autocomplete="off" required autofocus
               value="<?= h($_POST['tnik'] ?? '') ?>">
      </div>
      <div class="auth-field">
        <label for="regUser">Username</label>
        <input type="text" id="regUser" name="tuser" minlength="4" maxlength="20" placeholder="4-20 characters"
               autocomplete="username" autocapitalize="none" spellcheck="false" required value="<?= h($_POST['tuser'] ?? '') ?>">
      </div>
      <div class="auth-field">
        <label for="registerPassword">Password</label>
        <div class="auth-pw">
          <input id="registerPassword" name="tpass" type="password" autocomplete="new-password" required minlength="6" placeholder="At least 6 characters">
          <button type="button" class="auth-eye" data-toggle="registerPassword" aria-label="Show password">Show</button>
        </div>
      </div>
      <div class="auth-field">
        <label for="registerPasswordConfirm">Confirm password</label>
        <div class="auth-pw">
          <input id="registerPasswordConfirm" name="tpass2" type="password" autocomplete="new-password" required>
          <button type="button" class="auth-eye" data-toggle="registerPasswordConfirm" aria-label="Show password">Show</button>
        </div>
      </div>
      <button type="submit" name="cdaftar" value="1" class="auth-btn">Create account</button>
    </form>
    </div>
  </main>

  <p class="foot-note">Already have an account? <a href="login.php">Sign in</a></p>

  <?php theme_toggle_script(); ?>
  <script>
    document.querySelectorAll('[data-toggle]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var input = document.getElementById(btn.dataset.toggle);
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.textContent = show ? 'Hide' : 'Show';
        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      });
    });
  </script>
</body>
</html>
