<?php
$id = (int) ($_GET['id'] ?? 0);
$kosong = ['nik' => '', 'nama' => '', 'jk' => 'L', 'tempat_lahir' => '', 'tgl_lahir' => '', 'alamat' => '',
    'rt' => '', 'rw' => '', 'agama' => '', 'status_kawin' => '', 'pekerjaan' => ''];
$daftar_agama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
$daftar_kawin = ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'];
$data = $kosong;
if ($id > 0) {
    $data = $db->get("penduduk", ['id' => $id]);
    if (!$data) {
        flash("Data penduduk tidak ditemukan.", "danger");
        redirect("./?page=penduduk");
    }
}

$error = "";
if (isset($_POST['csimpan'])) {
    csrf_check();
    foreach ($kosong as $k => $v) {
        $data[$k] = trim($_POST[$k] ?? '');
    }

    if (!preg_match('/^[0-9]{16}$/', $data['nik'])) {
        $error = "NIK harus 16 digit angka.";
    } elseif (!in_array($data['jk'], ['L', 'P'])) {
        $error = "Jenis kelamin tidak valid.";
    } elseif (!in_array($data['agama'], $daftar_agama, true)) {
        $error = "Agama harus dipilih.";
    } elseif (!in_array($data['status_kawin'], $daftar_kawin, true)) {
        $error = "Status perkawinan harus dipilih.";
    } else {
        // NIK tidak boleh kembar
        $ada = $db->get("penduduk", ['nik' => $data['nik']]);
        if ($ada && $ada['id'] != $id) {
            $error = "NIK sudah terdaftar atas nama " . $ada['nama'] . ".";
        }
    }

    if ($error === "") {
        $simpan = $data;
        $simpan['tgl_lahir'] = $data['tgl_lahir'] === '' ? null : $data['tgl_lahir'];
        if ($id == 0) {
            $db->insert("penduduk", $simpan);
        } else {
            $db->save("penduduk", $simpan, ['id' => $id]);
        }
        log_aktivitas($id == 0 ? 'Tambah penduduk' : 'Edit penduduk', $data['nama'] . ' (' . $data['nik'] . ')');
        flash("Data penduduk berhasil disimpan.");
        echo "<script>window.location.assign('./?page=penduduk');</script>";
        exit;
    }
}

function opsi($daftar, $terpilih)
{
    echo '<option value=""' . (($terpilih ?? '') === '' ? ' selected' : '') . '</option>';
    foreach ($daftar as $v) {
        echo '<option' . ($v == $terpilih ? ' selected' : '') . '>' . h($v) . '</option>';
    }
}

page_start($id ? 'Edit Penduduk' : 'Tambah Penduduk', 'Form Data Penduduk');
?>
<?php if ($error) { ?><div class="alert alert-danger"><?= h($error) ?></div><?php } ?>
<form method="post" action="">
  <?= csrf_field() ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">NIK</label>
      <input type="text" name="nik" class="form-control" required maxlength="16" pattern="[0-9]{16}" value="<?= h($data['nik']) ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">Nama Lengkap</label>
      <input type="text" name="nama" class="form-control" required maxlength="100" value="<?= h($data['nama']) ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Jenis Kelamin</label>
      <select name="jk" class="form-select">
        <option value="L" <?= $data['jk'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
        <option value="P" <?= $data['jk'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Tempat Lahir</label>
      <input type="text" name="tempat_lahir" class="form-control" maxlength="60" value="<?= h($data['tempat_lahir']) ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Tanggal Lahir</label>
      <input type="date" name="tgl_lahir" class="form-control" value="<?= h($data['tgl_lahir']) ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">Alamat / Dusun</label>
      <input type="text" name="alamat" class="form-control" maxlength="255" value="<?= h($data['alamat']) ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label">RT</label>
      <input type="text" name="rt" class="form-control" maxlength="3" value="<?= h($data['rt']) ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label">RW</label>
      <input type="text" name="rw" class="form-control" maxlength="3" value="<?= h($data['rw']) ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Agama</label>
      <select name="agama" class="form-select" required><?php opsi($daftar_agama, $data['agama']); ?></select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Status Perkawinan</label>
      <select name="status_kawin" class="form-select" required><?php opsi($daftar_kawin, $data['status_kawin']); ?></select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Pekerjaan</label>
      <input type="text" name="pekerjaan" class="form-control" maxlength="60" value="<?= h($data['pekerjaan']) ?>">
    </div>
  </div>
  <div class="mt-4">
    <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary">
    <a href="./?page=penduduk" class="btn btn-outline-secondary">Batal</a>
  </div>
</form>
<?php page_end(); ?>