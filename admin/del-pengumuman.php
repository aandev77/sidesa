<?php
$id = (int) ($_GET['id'] ?? 0);

if (!empty($id)) {
    token_check();
        $db->del("pengumuman", ['id' => $id]);
        log_aktivitas('Hapus pengumuman', '#' . $id);
        flash("Pengumuman berhasil dihapus.");
}
echo "<script>window.location.assign('./?page=pengumuman');</script>";
