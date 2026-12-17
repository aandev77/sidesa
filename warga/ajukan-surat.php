<?php
if (!$pendudukId) {
    flash("Akun Anda belum terhubung dengan data penduduk. Hubungi perangkat desa.", "warning");
    redirect("./");
}

$error = "";
if (isset($_POST['ckirim'])) {
    csrf_check();
    $jenis = $_POST['jenis'] ?? '';
    $keperluan = trim($_POST['keperluan'] ?? '');

    if (!in_array($jenis, jenis_surat())) {
        $error = "Jenis surat tidak valid.";
    } elseif ($keperluan === '') {
        $error = "Keperluan wajib diisi.";
    } else {
        $db->insert("surat", [
            'penduduk_id' => $pendudukId,
            'jenis' => $jenis,
            'keperluan' => mb_substr($keperluan, 0, 255),
            'status' => 'diajukan',
            'waktu' => date("Y-m-d H:i:s")
        ]);
        log_aktivitas('Ajukan surat', $jenis);
        flash("Permohonan surat berhasil dikirim. Pantau statusnya di Riwayat Surat.");
        echo "<script>window.location.assign('./?page=riwayat-surat');</script>";
        exit;
    }
}

page_start('Ajukan Surat', 'Form Permohonan Surat');
?>
<?php if ($error) { ?><div class="alert alert-danger"><?= h($error) ?></div><?php } ?>
<form method="post" action="">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label">Jenis Surat</label>
    <select name="jenis" class="form-select" required>
      <?php foreach (jenis_surat() as $j) { ?>
        <option <?= ($_POST['jenis'] ?? '') == $j ? 'selected' : '' ?>><?= h($j) ?></option>
      <?php } ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Keperluan</label>
    <textarea name="keperluan" class="form-control" rows="3" maxlength="255" required placeholder="Contoh: Melengkapi berkas melamar pekerjaan"><?= h($_POST['keperluan'] ?? '') ?></textarea>
  </div>
  <input type="submit" name="ckirim" value="Kirim Permohonan" class="btn btn-primary">
  <a href="./" class="btn btn-outline-secondary">Batal</a>
</form>
<?php page_end(); ?>
