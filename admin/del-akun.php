<?php
$id = (int) ($_GET['id'] ?? 0);

if (!empty($id)) {
    token_check();
    // hanya akun warga yang boleh dihapus
    if ($db->del("users", ['id' => $id, 'role' => 'warga'])) {
        foto_hapus($id);
        log_aktivitas('Hapus akun warga', '#' . $id);
        flash("Akun berhasil dihapus. Data penduduk tidak ikut terhapus.");
    }
}
echo "<script>window.location.assign('./?page=akun-warga');</script>";
