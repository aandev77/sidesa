<?php
$tcari = trim($_POST['tcari'] ?? $_GET['tcari'] ?? '');
$_GET['tcari'] = $tcari; // supaya kata kunci terbawa ke halaman berikutnya
$per = 10;

if ($tcari === '') {
    $total = (int) $db->sql("select count(*) c from pengumuman")[0]['c'];
} else {
    $total = (int) $db->sql("select count(*) c from pengumuman where judul like ?", ["%$tcari%"])[0]['c'];
}
[$hal, $offset, $pages] = pg_hitung($total, $per);
$lim = " limit " . (int) $per . " offset " . (int) $offset;
$data = $tcari === ''
    ? $db->sql("select * from pengumuman order by waktu desc" . $lim)
    : $db->sql("select * from pengumuman where judul like ? order by waktu desc" . $lim, ["%$tcari%"]);

page_start('Pengaturan Pengumuman', 'Daftar Pengumuman');
?>
<script>
function konfirmasi(id) {
  if (confirm("Apakah data akan dihapus?") == true) {
    window.location.assign("./?page=hapus-pengumuman&id=" + id + "&token=<?= csrf_token() ?>");
  }
}
</script>
<form method="post" action="./?page=pengumuman" class="row g-2 mb-3">
  <div class="col-auto"><a href="./?page=tambah-pengumuman" class="btn btn-success" title="Tambah" aria-label="Tambah"><i class="bi bi-plus-lg"></i></a></div>
  <div class="col-sm-5 col-md-4"><input type="text" name="tcari" class="form-control" placeholder="Cari judul..." value="<?= h($tcari) ?>"></div>
  <div class="col-auto">
    <button type="submit" name="ccari" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
    <?php if ($tcari !== '') { ?><a href="./?page=pengumuman" class="btn btn-outline-secondary">Reset</a><?php } ?>
  </div>
</form>

<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
  <thead>
  <tr><th>No</th><th>Judul</th><th>Waktu</th><th>Opsi</th></tr>
  </thead>
  <tbody>
  <?php $n = $offset; foreach ($data as $d) { $n++; ?>
      <tr>
        <td><?= $n ?></td>
        <td><?= h($d['judul']) ?></td>
        <td><?= tgl_indo($d['waktu'], true) ?></td>
        <td><div class="aksi">
          <a href="./?page=edit-pengumuman&id=<?= (int) $d['id'] ?>" class="btn btn-primary btn-sm" title="Edit" aria-label="Edit"><i class="bi bi-pencil-square"></i></a>
          <a href="javascript:konfirmasi(<?= (int) $d['id'] ?>)" class="btn btn-danger btn-sm" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></a></div></td>
      </tr>
  <?php } ?>
  <?php if (count($data) == 0) { ?>
    <tr><td colspan="4" class="text-center text-secondary">Tidak ditemukan data<?= $tcari !== '' ? ' untuk kata kunci <b>' . h($tcari) . '</b>' : '' ?>.</td></tr>
  <?php } ?>
  </tbody>
</table>
</div>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
  <small class="text-secondary"><?= pg_info($offset, count($data), $total) ?></small>
  <?php pg_tampil($hal, $pages); ?>
</div>
<?php page_end(); ?>
