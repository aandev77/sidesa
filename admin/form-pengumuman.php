<?php
$id = (int) ($_GET['id'] ?? 0);
$data = ['judul' => '', 'isipengumuman' => ''];
if ($id > 0) {
    $data = $db->get("pengumuman", ['id' => $id]);
    if (!$data) {
        flash("Data pengumuman tidak ditemukan.", "danger");
        redirect("./?page=pengumuman");
    }
}

if (isset($_POST['csimpan'])) {
    csrf_check();
    $tjudul = trim($_POST['tjudul']);
    $tisi = trim($_POST['tisi']);
    $waktu = date("Y-m-d H:i:s");

    if ($id == 0) {
        $db->insert("pengumuman", [
            'judul' => $tjudul,
            'isipengumuman' => $tisi,
            'waktu' => $waktu
        ]);
    } else {
        $db->save("pengumuman", [
            'judul' => $tjudul,
            'isipengumuman' => $tisi,
            'waktu' => $waktu
        ], ['id' => $id]);
    }

    log_aktivitas($id == 0 ? 'Tambah pengumuman' : 'Edit pengumuman', mb_substr($tjudul, 0, 80));
    flash("Pengumuman berhasil disimpan.");
    echo "<script>window.location.assign('./?page=pengumuman');</script>";
        exit;
}

page_start($id ? 'Edit Pengumuman' : 'Tambah Pengumuman', 'Form Pengumuman');
?>
<form method="post" action="">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label">Judul Pengumuman</label>
    <input type="text" name="tjudul" class="form-control" required maxlength="100" value="<?= h($data['judul']) ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Isi Pengumuman</label>
    <textarea class="form-control" name="tisi" rows="6" required><?= h($data['isipengumuman']) ?></textarea>
  </div>
  <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary">
  <a href="./?page=pengumuman" class="btn btn-outline-secondary">Batal</a>
</form>
<?php page_end(); ?>
