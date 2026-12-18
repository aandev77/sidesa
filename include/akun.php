<?php
function akun_saya()
{
    global $db;
    $uid = (int) ($_SESSION['uid'] ?? 0);
    return $uid > 0 ? $db->get("users", ['id' => $uid]) : false;
}

function halaman_ganti_password()
{
    global $db, $base, $roleLabel;
    $akun = akun_saya();
    if (!$akun) {
        redirect($base . "logout.php");
    }
    $error = "";

    if (isset($_POST['csimpan'])) {
        csrf_check();
        $lama = $_POST['lama'] ?? '';
        $baru = $_POST['baru'] ?? '';
        $ulang = $_POST['ulang'] ?? '';

        if (!password_verify($lama, $akun['pass'])) {
            $error = "Password lama salah.";
        } elseif (strlen($baru) < 6) {
            $error = "Password baru minimal 6 karakter.";
        } elseif ($baru !== $ulang) {
            $error = "Konfirmasi password baru tidak sama.";
        } elseif ($baru === $lama) {
            $error = "Password baru tidak boleh sama dengan password lama.";
        } elseif ($db->save("users", ['pass' => password_hash($baru, PASSWORD_DEFAULT)], ['id' => $akun['id']])) {
            session_regenerate_id(true);
            log_aktivitas('Ganti password');
            flash("Password berhasil diganti.");
            redirect("./?page=ganti-password");
        } else {
            $error = "Gagal menyimpan password baru.";
        }
    }

    page_start('Ganti Password', 'Keamanan Akun');
?>
<?php if ($error) { ?><div class="alert alert-danger"><?= h($error) ?></div><?php } ?>
<div class="row"><div class="col-md-8 col-lg-5">
  <form method="post" action="" autocomplete="off">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label class="form-label">Password Lama</label>
      <input type="password" name="lama" class="form-control pw" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Password Baru</label>
      <input type="password" name="baru" class="form-control pw" required minlength="6">
      <div class="form-text">Minimal 6 karakter.</div>
    </div>
    <div class="mb-3">
      <label class="form-label">Ulangi Password Baru</label>
      <input type="password" name="ulang" class="form-control pw" required minlength="6">
    </div>
    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" id="lihat">
      <label class="form-check-label" for="lihat">Tampilkan password</label>
    </div>
    <input type="submit" name="csimpan" value="Ganti Password" class="btn btn-primary">
    <a href="./" class="btn btn-outline-secondary">Batal</a>
  </form>
</div></div>
<script>
  document.getElementById('lihat').addEventListener('change', function () {
    var tampil = this.checked;
    document.querySelectorAll('.pw').forEach(function (i) { i.type = tampil ? 'text' : 'password'; });
  });
</script>
<?php page_end();
}