<?php
/* Fungsi bantu umum */

// escape output supaya aman dari XSS. Pakai h() setiap menampilkan data dari database.
function h($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    header("location: $url");
    exit;
}

// proteksi halaman: hanya role tertentu yang boleh masuk
function cek_login($role, $loginUrl)
{
    if (!isset($_SESSION['login']) || !isset($_SESSION[$role])) {
        redirect($loginUrl);
    }
}

// CSRF
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function csrf_check()
{
    $t = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $t)) {
        http_response_code(419);
        die("Token form tidak valid. Silakan kembali dan muat ulang halaman.");
    }
}

// cek token pada link hapus (?token=...)
function token_check()
{
    if (!hash_equals(csrf_token(), (string) ($_GET['token'] ?? ''))) {
        http_response_code(419);
        die("Link hapus tidak valid. Silakan kembali dan muat ulang halaman.");
    }
}

// pesan sekali tampil (flash)
function flash($pesan, $tipe = 'success')
{
    $_SESSION['flash'] = ['pesan' => $pesan, 'tipe' => $tipe];
}
function flash_show()
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . h($f['tipe']) . ' alert-dismissible fade show" role="alert">'
            . h($f['pesan'])
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    }
}

function tgl_indo($tanggal, $dengan_jam = false)
{
    if (empty($tanggal) || $tanggal == '0000-00-00') {
        return '-';
    }
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($tanggal);
    $s = date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
    if ($dengan_jam) {
        $s .= ' ' . date('H:i', $t);
    }
    return $s;
}

function badge_status($status)
{
    $warna = ['diajukan' => 'secondary', 'diproses' => 'warning', 'selesai' => 'success', 'ditolak' => 'danger'];
    return '<span class="badge text-bg-' . ($warna[$status] ?? 'secondary') . '">' . h(ucfirst($status)) . '</span>';
}

// daftar jenis surat yang bisa diajukan warga
function jenis_surat()
{
    return [
        'Surat Keterangan Domisili',
        'Surat Keterangan Tidak Mampu',
        'Surat Keterangan Usaha',
        'Surat Pengantar KTP/KK',
        'Surat Keterangan Kelahiran',
        'Surat Keterangan Kematian',
    ];
}

// ---------- Log aktivitas ----------
// catat tindakan ke tabel log_aktivitas. Tidak pernah menggagalkan halaman (insert() menelan error).
// $user boleh diisi manual (dipakai saat login, sebelum session terisi): ['id'=>, 'nama'=>, 'role'=>]
function log_aktivitas($aksi, $keterangan = '', $user = null)
{
    global $db;
    if (!isset($db)) { return; }
    $db->insert("log_aktivitas", [
        'user_id' => $user['id'] ?? ($_SESSION['uid'] ?? null),
        'nama' => mb_substr((string) ($user['nama'] ?? ($_SESSION['nama'] ?? 'Tamu')), 0, 100),
        'role' => $user['role'] ?? (isset($_SESSION['admin']) ? 'admin' : (isset($_SESSION['warga']) ? 'warga' : null)),
        'aksi' => mb_substr($aksi, 0, 40),
        'keterangan' => mb_substr((string) $keterangan, 0, 255),
        'ip' => mb_substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
        'waktu' => date("Y-m-d H:i:s"),
    ]);
}

// kategori pengaduan warga
function kategori_pengaduan()
{
    return ['Infrastruktur', 'Kebersihan & Lingkungan', 'Keamanan & Ketertiban', 'Pelayanan Desa', 'Lainnya'];
}

