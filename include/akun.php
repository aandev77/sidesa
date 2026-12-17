<?php
/* Akun, foto profil, ganti password */

/* ---------- Akun & foto profil (dulu inc/akun.php) ---------- */

// baris akun yang sedang login, atau false
function akun_saya()
{
    global $db;
    $uid = (int) ($_SESSION['uid'] ?? 0);
    return $uid > 0 ? $db->get("users", ['id' => $uid]) : false;
}

/* ---------- Foto profil ----------
 * Disimpan di assets/img/profil/user-{id}.jpg (tanpa perubahan database). */
const FOTO_MAKS_BYTE = 2097152; // 2 MB
const FOTO_UKURAN = 400;        // hasil akhir 400x400 px

function foto_dir()
{
    return dirname(__DIR__) . '/assets/img/profil/';
}

function foto_file($uid)
{
    $f = glob(foto_dir() . 'user-' . (int) $uid . '.*');
    return $f ? $f[0] : false;
}

// gambar kosong (siluet abu-abu) untuk akun yang belum mengunggah foto
function foto_kosong()
{
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 160 160"><rect width="160" height="160" fill="#dee2e6"/>'
        . '<circle cx="80" cy="62" r="28" fill="#adb5bd"/><path d="M24 160c0-34 25-56 56-56s56 22 56 56z" fill="#adb5bd"/></svg>';
    return 'data:image/svg+xml;base64,' . base64_encode($svg);
}

// URL foto, atau gambar kosong jika belum ada. $base = '' atau '../'
function foto_url($uid, $base)
{
    $f = foto_file($uid);
    return $f ? $base . 'assets/img/profil/' . basename($f) . '?v=' . filemtime($f) : foto_kosong();
}

function foto_hapus($uid)
{
    foreach (glob(foto_dir() . 'user-' . (int) $uid . '.*') ?: [] as $f) {
        @unlink($f);
    }
}

// Simpan foto upload. Return "" jika sukses, atau pesan error.
function foto_simpan($uid, $file)
{
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return "Pilih file foto terlebih dahulu.";
    }
    if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE]) || $file['size'] > FOTO_MAKS_BYTE) {
        return "Ukuran foto maksimal 2 MB.";
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return "Upload foto gagal. Silakan coba lagi.";
    }

    $info = @getimagesize($file['tmp_name']);
    $tipe = $info[2] ?? 0;
    if (!in_array($tipe, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP])) {
        return "Format foto harus JPG, PNG, atau WEBP.";
    }
    if ($info[0] * $info[1] > 25000000) {
        return "Dimensi foto terlalu besar.";
    }

    $dir = foto_dir();
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
        return "Folder assets/img/profil tidak bisa dibuat. Periksa izin folder.";
    }
    if (!is_writable($dir)) {
        return "Folder assets/img/profil tidak bisa ditulis. Periksa izin folder.";
    }
    if (!file_exists($dir . '.htaccess')) {
        @file_put_contents($dir . '.htaccess', "<FilesMatch \"\\.(php|phtml|phar|php[0-9])$\">\n  Require all denied\n</FilesMatch>\nOptions -Indexes\n");
    }

    $punyaGd = function_exists('imagecreatetruecolor') && function_exists('imagejpeg');
    if ($punyaGd && $tipe == IMAGETYPE_WEBP && !function_exists('imagecreatefromwebp')) {
        return "Server belum mendukung WEBP. Gunakan JPG atau PNG.";
    }
    if ($punyaGd) {
        // baca ulang gambar lalu simpan sebagai JPEG persegi 400x400 (sekaligus membersihkan isi file)
        $src = $tipe == IMAGETYPE_JPEG ? @imagecreatefromjpeg($file['tmp_name'])
            : ($tipe == IMAGETYPE_PNG ? @imagecreatefrompng($file['tmp_name']) : @imagecreatefromwebp($file['tmp_name']));
        if (!$src) {
            return "File gambar tidak dapat dibaca.";
        }
        // putar sesuai orientasi kamera (foto HP)
        if ($tipe == IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $ex = @exif_read_data($file['tmp_name']);
            $o = $ex['Orientation'] ?? 1;
            $sudut = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
            if ($sudut) {
                $putar = imagerotate($src, $sudut, 0);
                if ($putar) { $src = $putar; }
            }
        }
        $w = imagesx($src);
        $h = imagesy($src);
        $s = min($w, $h);
        $dst = imagecreatetruecolor(FOTO_UKURAN, FOTO_UKURAN);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, intdiv($w - $s, 2), intdiv($h - $s, 2), FOTO_UKURAN, FOTO_UKURAN, $s, $s);
        foto_hapus($uid);
        $ok = imagejpeg($dst, $dir . 'user-' . (int) $uid . '.jpg', 88);
        imagedestroy($src);
        imagedestroy($dst);
        return $ok ? "" : "Foto gagal disimpan.";
    }

    // tanpa ekstensi GD: simpan apa adanya (tetap tervalidasi sebagai gambar)
    $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$tipe];
    foto_hapus($uid);
    return move_uploaded_file($file['tmp_name'], $dir . 'user-' . (int) $uid . '.' . $ext) ? "" : "Foto gagal disimpan.";
}

/* ---------- Halaman akun (dulu inc/ganti-password) ---------- */

// Halaman Ganti Password - dipakai admin & warga.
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
