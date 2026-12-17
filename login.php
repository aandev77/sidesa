<?php
require_once 'config.php';
$db = new Database();

if (isset($_SESSION['login'])) {
    if (isset($_SESSION['admin'])) {
        redirect("./admin");
    } elseif (isset($_SESSION['warga'])) {
        redirect("./warga");
    }
}

$error = "";

if (isset($_POST['clogin'])) {
    csrf_check();

    $user = trim($_POST['tuser'] ?? '');
    $pass = $_POST['tpass'] ?? '';

    $data = $db->get("users", ['user' => $user]);

    if ($data && password_verify($pass, $data['pass'])) {
        session_regenerate_id(true);

        $_SESSION['login'] = true;
        $_SESSION['uid'] = $data['id'];
        $_SESSION['nama'] = $data['user'];
        $_SESSION['penduduk_id'] = $data['penduduk_id'];
        log_aktivitas('Login', 'Berhasil masuk sebagai ' . $data['role'], ['id' => $data['id'], 'nama' => $data['user'], 'role' => $data['role']]);

        if ($data['role'] == "admin") {
            $_SESSION['admin'] = true;
            redirect("./admin");

        } elseif ($data['role'] == "warga") {
            $_SESSION['warga'] = true;

            if ($data['penduduk_id']) {
                $p = $db->get("penduduk", [
                    'id' => $data['penduduk_id']
                ]);

                if ($p) {
                    $_SESSION['nama'] = $p['nama'];
                }
            }

            redirect("./warga");
        }
    }

    log_aktivitas('Login gagal', 'Username: ' . mb_substr($user, 0, 40), ['id' => null, 'nama' => $user !== '' ? $user : 'Tamu', 'role' => null]);
    $error = "Incorrect username or password.";
}

$base = '';
$judul = 'Si Desa - Sign in';
?>

<!doctype html>
<html lang="id" data-lte-color-mode="off">

<head>
    <?php layout_head(); ?>

    <link rel="stylesheet" href="assets/css/base.css?v=<?= filemtime(__DIR__ . '/assets/css/base.css') ?>">
    <link rel="stylesheet" href="assets/css/login.css?v=<?= filemtime(__DIR__ . '/assets/css/login.css') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">

</head>

<body class="auth-page auth-simple">

    <header class="auth-top">
        <div>
            <a href="index.php"
               class="auth-back"
               title="Back to home"
               aria-label="Back to home">
                <i class="bi bi-box-arrow-right"></i>
            </a>

            <?= theme_toggle() ?>
        </div>
    </header>

    <main class="auth-box">

        <a href="./" class="auth-logo" aria-label="Si Desa">
            <?= logo_sidesa() ?>
        </a>

        <p class="auth-lead">
            Sign in to your account
        </p>

        <div class="auth-panel">

            <?php flash_show(); ?>

            <?php if ($error) { ?>
                <p class="auth-error" role="alert">
                    <?= h($error) ?>
                </p>
            <?php } ?>

            <form action="" method="post">

                <?= csrf_field() ?>

                <div class="auth-field">
                    <label for="loginUser">Username</label>

                    <input
                        id="loginUser"
                        name="tuser"
                        type="text"
                        autocomplete="username"
                        autocapitalize="none"
                        spellcheck="false"
                        required
                        autofocus
                        value="<?= h($_POST['tuser'] ?? '') ?>">
                </div>

                <div class="auth-field">
                    <label for="loginPassword">Password</label>

                    <div class="auth-pw">
                        <input
                            id="loginPassword"
                            name="tpass"
                            type="password"
                            autocomplete="current-password"
                            required>

                        <button
                            type="button"
                            class="auth-eye"
                            data-toggle="loginPassword"
                            aria-label="Show password">
                            Show
                        </button>
                    </div>
                </div>

                <button
                    type="submit"
                    name="clogin"
                    value="1"
                    class="auth-btn">
                    Sign in
                </button>

            </form>
        </div>

    </main>

    <p class="foot-note">
        Don't have an account?
        <a href="register.php">Sign up</a>
    </p>

    <?php theme_toggle_script(); ?>

    <script>
        document.querySelectorAll('[data-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {

                var input = document.getElementById(btn.dataset.toggle);
                var show = input.type === 'password';

                input.type = show ? 'text' : 'password';

                btn.textContent = show ? 'Hide' : 'Show';

                btn.setAttribute(
                    'aria-label',
                    show ? 'Hide password' : 'Show password'
                );
            });
        });
    </script>

</body>
</html>
