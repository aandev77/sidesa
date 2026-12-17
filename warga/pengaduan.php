<?php
if (!$pendudukId) {
    flash("Akun Anda belum terhubung dengan data penduduk. Hubungi perangkat desa.", "warning");
    redirect("./");
}

$error = "";
if (isset($_POST['ckirim'])) {
    csrf_check();
    $kategori = $_POST['kategori'] ?? '';
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');

    if (!in_array($kategori, kategori_pengaduan(), true)) {
        $error = "Kategori tidak valid.";
    } elseif ($judul === '' || $isi === '') {
        $error = "Judul dan isi pengaduan wajib diisi.";
    } else {
        $db->insert("pengaduan", [
            'penduduk_id' => $pendudukId,
            'kategori' => $kategori,
            'judul' => mb_substr($judul, 0, 100),
            'isi' => mb_substr($isi, 0, 2000),
            'status' => 'diajukan',
            'waktu' => date("Y-m-d H:i:s")
        ]);
        log_aktivitas('Kirim pengaduan', '"' . mb_substr($judul, 0, 60) . '"');
        flash("Pengaduan berhasil dikirim. Pantau tanggapannya di halaman ini.");
        redirect("./?page=pengaduan");
    }
}

$riwayat = $db->sql("select * from pengaduan where penduduk_id = ? order by waktu desc", [$pendudukId]);

page_header('Pengaduan');
?>
<div class="row">
  <div class="col-lg-5 mb-3">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Sampaikan Pengaduan</h3></div>
      <div class="card-body">
        <?php if ($error) { ?><div class="alert alert-danger"><?= h($error) ?></div><?php } ?>
        <form method="post" action="">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select" required>
              <?php foreach (kategori_pengaduan() as $k) { ?><option <?= ($_POST['kategori'] ?? '') === $k ? 'selected' : '' ?>><?= h($k) ?></option><?php } ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" maxlength="100" required value="<?= h($_POST['judul'] ?? '') ?>" placeholder="Contoh: Lampu jalan Dusun Kaler mati">
          </div>
          <div class="mb-3">
            <label class="form-label">Isi Pengaduan</label>
            <textarea name="isi" class="form-control" rows="5" maxlength="2000" required><?= h($_POST['isi'] ?? '') ?></textarea>
          </div>
          <input type="submit" name="ckirim" value="Kirim Pengaduan" class="btn btn-primary">
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-7 mb-3">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Pengaduan Saya</h3></div>
      <div class="card-body">
        <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead><tr><th>Tanggal</th><th>Judul</th><th>Status</th><th>Tanggapan</th></tr></thead>
          <tbody>
          <?php foreach ($riwayat as $r) { ?>
            <tr>
              <td class="text-nowrap"><?= tgl_indo($r['waktu'], true) ?></td>
              <td><?= h($r['judul']) ?><div class="small text-secondary"><?= h($r['kategori']) ?></div></td>
              <td><?= badge_status($r['status']) ?></td>
              <td><?= h($r['tanggapan']) ?></td>
            </tr>
          <?php } ?>
          <?php if (count($riwayat) == 0) { ?><tr><td colspan="4" class="text-center text-secondary">Belum ada pengaduan.</td></tr><?php } ?>
          </tbody>
        </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php page_footer(); ?>
