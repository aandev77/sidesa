<?php
$id = (int) ($_GET['id'] ?? 0);

if (!empty($id)) {
    token_check();
        $db->del("surat", ['id' => $id]);
        log_aktivitas('Hapus surat', '#' . $id);
        flash("Permohonan surat berhasil dihapus.");
}
echo "<script>window.location.assign('./?page=surat');</script>";
