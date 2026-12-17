<?php
$id = (int) ($_GET['id'] ?? 0);

if (!empty($id)) {
    token_check();
    if ($db->del("pengaduan", ['id' => $id])) {
        log_aktivitas('Hapus pengaduan', '#' . $id);
        flash("Pengaduan berhasil dihapus.");
    }
}
echo "<script>window.location.assign('./?page=pengaduan');</script>";
