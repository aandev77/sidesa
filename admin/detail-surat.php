<?php
$id = (int) ($_GET['id'] ?? 0);
$s = $id > 0 ? $db->sql("select s.*, p.nik, p.nama, p.alamat, p.rt, p.rw from surat s join penduduk p on p.id = s.penduduk_id where s.id = ?", [$id]) : [];
if (count($s) == 0) {
    flash("Permohonan surat tidak ditemukan.", "danger");
    redirect("./?page=surat");
}
$s = $s[0];

if (isset($_POST['csimpan'])) {
    csrf_check();
    $status = $_POST['status'] ?? '';
    $catatan = trim($_POST['catatan'] ?? '');

    if (in_array($status, ['diajukan', 'diproses', 'selesai', 'ditolak'])) {
        $db->save("surat", ['status' => $status, 'catatan' => $catatan], ['id' => $id]);
        log_aktivitas('Proses surat', '#' . $id . ' ' . $s['jenis'] . ' menjadi ' . $status);
        flash("Status permohonan surat diperbarui.");
    }
    echo "<script>window.location.assign('./?page=surat');</script>";
        exit;
}

page_start('Detail Permohonan Surat', 'Permohonan #' . $s['id']);
?>
<div class="row">
  <div class="col-md-6">
    <table class="table table-borderless">
      <tr><th style="width:150px">Tanggal</th><td><?= tgl_indo($s['waktu'], true) ?></td></tr>
      <tr><th>Pemohon</th><td><?= h($s['nama']) ?></td></tr>
      <tr><th>NIK</th><td><?= h($s['nik']) ?></td></tr>
      <tr><th>Alamat</th><td><?= h($s['alamat']) ?>, RT <?= h($s['rt']) ?>/RW <?= h($s['rw']) ?></td></tr>
      <tr><th>Jenis Surat</th><td><?= h($s['jenis']) ?></td></tr>
      <tr><th>Keperluan</th><td><?= h($s['keperluan']) ?></td></tr>
      <tr><th>Status Saat Ini</th><td><?= badge_status($s['status']) ?></td></tr>
    </table>
  </div>
  <div class="col-md-6">
    <form method="post" action="">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">Ubah Status</label>
        <select name="status" class="form-select">
          <?php foreach (['diajukan', 'diproses', 'selesai', 'ditolak'] as $st) { ?>
            <option value="<?= $st ?>" <?= $s['status'] == $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Catatan untuk warga (opsional)</label>
        <textarea name="catatan" class="form-control" rows="3" maxlength="255"><?= h($s['catatan']) ?></textarea>
      </div>
      <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary">
      <a href="./?page=surat" class="btn btn-outline-secondary">Kembali</a>
      <?php if ($s['status'] == 'selesai') { ?>
        <a href="./?page=cetak-surat&id=<?= (int) $s['id'] ?>" target="_blank" class="btn btn-outline-primary"><i class="bi bi-printer"></i> Cetak</a>
      <?php } ?>
    </form>
  </div>
</div>
<?php page_end(); ?>
