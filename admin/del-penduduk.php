<?php
$id = (int) ($_GET['id'] ?? 0);

if (!empty($id)) {
    token_check();
    // akun warga & surat milik penduduk ini ikut terhapus lewat foreign key (ON DELETE CASCADE)
    foreach ($db->getWhere("users", ['penduduk_id' => $id]) as $u) {
        foto_hapus($u['id']); // foto profil akun ikut dihapus
    }
    $pen = $db->get("penduduk", ['id' => $id]);
    $db->del("penduduk", ['id' => $id]);
    log_aktivitas('Hapus penduduk', $pen ? $pen['nama'] . ' (' . $pen['nik'] . ')' : '#' . $id);
    flash("Data penduduk berhasil dihapus.");
}
echo "<script>window.location.assign('./?page=penduduk');</script>";
