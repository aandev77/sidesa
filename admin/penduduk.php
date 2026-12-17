<?php
$tcari = trim($_POST['tcari'] ?? $_GET['tcari'] ?? '');
$_GET['tcari'] = $tcari; // supaya kata kunci terbawa ke halaman berikutnya
$per = 10;

if ($tcari === '') {
    $total = (int) $db->sql("select count(*) c from penduduk")[0]['c'];
} else {
    $total = (int) $db->sql("select count(*) c from penduduk where nama like ? or nik like ?", ["%$tcari%", "%$tcari%"])[0]['c'];
}
[$hal, $offset, $pages] = pg_hitung($total, $per);
$lim = " limit " . (int) $per . " offset " . (int) $offset;
$data = $tcari === ''
    ? $db->sql("select * from penduduk order by nama" . $lim)
    : $db->sql("select * from penduduk where nama like ? or nik like ? order by nama" . $lim, ["%$tcari%", "%$tcari%"]);

page_start('Data Penduduk', 'Daftar Penduduk');
?>
<script>
function konfirmasi(id) {
  if (confirm("Hapus data penduduk ini beserta akun dan surat miliknya?") == true) {
    window.location.assign("./?page=hapus-penduduk&id=" + id + "&token=<?= csrf_token() ?>");
  }
}
</script>
<form method="post" action="./?page=penduduk" class="row g-2 mb-3">
  <div class="col-auto"><a href="./?page=tambah-penduduk" class="btn btn-success" title="Tambah" aria-label="Tambah"><i class="bi bi-plus-lg"></i></a></div>
  <div class="col-sm-5 col-md-4"><input type="text" name="tcari" class="form-control" placeholder="Cari nama atau NIK..." value="<?= h($tcari) ?>"></div>
  <div class="col-auto">
    <button type="submit" name="ccari" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
    <?php if ($tcari !== '') { ?><a href="./?page=penduduk" class="btn btn-outline-secondary">Reset</a><?php } ?>
  </div>
</form>

<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
  <thead>
  <tr><th>No</th><th>NIK</th><th>Nama</th><th>JK</th><th>Alamat</th><th>RT/RW</th><th>Agama</th><th>Status Perkawinan</th><th>Pekerjaan</th><th>Opsi</th></tr>
  </thead>
  <tbody>
  <?php $n = $offset; foreach ($data as $d) { $n++; ?>
      <tr>
        <td><?= $n ?></td>
        <td><?= h($d['nik']) ?></td>
        <td><?= h($d['nama']) ?></td>
        <td><?= h($d['jk']) ?></td>
        <td><?= h($d['alamat']) ?></td>
        <td><?= h($d['rt']) ?>/<?= h($d['rw']) ?></td>
        <td><?= h($d['agama']) ?></td>
        <td><?= h($d['status_kawin']) ?></td>
        <td><?= h($d['pekerjaan']) ?></td>
        <td><div class="aksi">
          <a href="./?page=edit-penduduk&id=<?= (int) $d['id'] ?>" class="btn btn-primary btn-sm" title="Edit" aria-label="Edit"><i class="bi bi-pencil-square"></i></a>
          <a href="javascript:konfirmasi(<?= (int) $d['id'] ?>)" class="btn btn-danger btn-sm" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></a></div></td>
      </tr>
  <?php } ?>
  <?php if (count($data) == 0) { ?>
    <tr><td colspan="10"class="text-center text-secondary">Tidak ditemukan data<?= $tcari !== '' ? ' untuk kata kunci <b>' . h($tcari) . '</b>' : '' ?>.</td></tr>
  <?php } ?>
  </tbody>
</table>
</div>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
  <small class="text-secondary"><?= pg_info($offset, count($data), $total) ?></small>
  <?php pg_tampil($hal, $pages); ?>
</div>
<?php page_end(); ?>