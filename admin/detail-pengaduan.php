<?php
$id = (int) ($_GET['id'] ?? 0);
$g = $id > 0 ? $db->sql("select g.*, p.nik, p.nama, p.alamat, p.rt, p.rw from pengaduan g join penduduk p on p.id = g.penduduk_id where g.id = ?", [$id]) : [];
if (count($g) == 0) {
    flash("Pengaduan tidak ditemukan.", "danger");
    redirect("./?page=pengaduan");
}
$g = $g[0];

if (isset($_POST['csimpan'])) {
    csrf_check();
    $status = $_POST['status'] ?? '';
    $tanggapan = trim($_POST['tanggapan'] ?? '');

    if (in_array($status, ['diajukan', 'diproses', 'selesai', 'ditolak'])) {
        $db->save("pengaduan", ['status' => $status, 'tanggapan' => $tanggapan], ['id' => $id]);
        log_aktivitas('Tanggapi pengaduan', '#' . $id . ' "' . mb_substr($g['judul'], 0, 60) . '" menjadi ' . $status);
        flash("Tanggapan pengaduan disimpan.");
    }
    echo "<script>window.location.assign('./?page=pengaduan');</script>";
    exit;
}

page_start('Detail Pengaduan', 'Pengaduan #' . $g['id']);
?>
<div class="row">
  <div class="col-md-6">
    <table class="table table-borderless">
      <tr><th style="width:150px">Tanggal</th><td><?= tgl_indo($g['waktu'], true) ?></td></tr>
      <tr><th>Pelapor</th><td><?= h($g['nama']) ?></td></tr>
      <tr><th>NIK</th><td><?= h($g['nik']) ?></td></tr>
      <tr><th>Alamat</th><td><?= h($g['alamat']) ?>, RT <?= h($g['rt']) ?>/RW <?= h($g['rw']) ?></td></tr>
      <tr><th>Kategori</th><td><?= h($g['kategori']) ?></td></tr>
      <tr><th>Judul</th><td><?= h($g['judul']) ?></td></tr>
      <tr><th>Isi Pengaduan</th><td><?= nl2br(h($g['isi'])) ?></td></tr>
      <tr><th>Status Saat Ini</th><td><?= badge_status($g['status']) ?></td></tr>
    </table>
  </div>
  <div class="col-md-6">
    <form method="post" action="">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">Ubah Status</label>
        <select name="status" class="form-select">
          <?php foreach (['diajukan', 'diproses', 'selesai', 'ditolak'] as $st) { ?>
            <option value="<?= $st ?>" <?= $g['status'] == $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Tanggapan untuk warga</label>
        <textarea name="tanggapan" class="form-control" rows="4" maxlength="255"><?= h($g['tanggapan']) ?></textarea>
      </div>
      <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary">
      <a href="./?page=pengaduan" class="btn btn-outline-secondary">Kembali</a>
    </form>
  </div>
</div>
<?php page_end(); ?>
