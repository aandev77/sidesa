<?php
$fstatus = $_GET['status'] ?? '';
$tcari = trim($_POST['tcari'] ?? $_GET['tcari'] ?? '');
$_GET['tcari'] = $tcari;
$validStatus = ['diajukan', 'diproses', 'selesai', 'ditolak'];
$per = 10;

$where = []; $par = [];
if (in_array($fstatus, $validStatus)) { $where[] = "g.status = ?"; $par[] = $fstatus; }
if ($tcari !== '') { $where[] = "(p.nama like ? or g.judul like ? or g.kategori like ?)"; array_push($par, "%$tcari%", "%$tcari%", "%$tcari%"); }
$w = count($where) ? " where " . implode(" and ", $where) : "";

$total = (int) $db->sql("select count(*) c from pengaduan g join penduduk p on p.id = g.penduduk_id" . $w, $par)[0]['c'];
[$hal, $offset, $pages] = pg_hitung($total, $per);
$data = $db->sql("select g.*, p.nama from pengaduan g join penduduk p on p.id = g.penduduk_id" . $w
    . " order by g.waktu desc limit " . (int) $per . " offset " . (int) $offset, $par);

page_start('Pengaduan Warga', 'Daftar Pengaduan Warga');
?>
<script>
function konfirmasi(id) {
  if (confirm("Hapus pengaduan ini?") == true) {
    window.location.assign("./?page=hapus-pengaduan&id=" + id + "&token=<?= csrf_token() ?>");
  }
}
</script>
<form method="post" action="./?page=pengaduan&status=<?= urlencode($fstatus) ?>" class="row g-2 mb-3">
  <div class="col-12 col-lg-auto">
    <a href="./?page=pengaduan" class="btn <?= $fstatus === '' ? 'btn-primary' : 'btn-outline-secondary' ?>">Semua</a>
    <?php
    $warnaFilter = ['diajukan' => 'secondary', 'diproses' => 'warning', 'selesai' => 'success', 'ditolak' => 'danger'];
    foreach ($validStatus as $s) { ?>
      <a href="./?page=pengaduan&status=<?= $s ?>" class="btn btn-<?= $fstatus === $s ? '' : 'outline-' ?><?= $warnaFilter[$s] ?>"><?= ucfirst($s) ?></a>
    <?php } ?>
  </div>
  <div class="col-sm-6 col-md-4 ms-lg-auto"><input type="text" name="tcari" class="form-control" placeholder="Cari pelapor, judul, atau kategori..." value="<?= h($tcari) ?>"></div>
  <div class="col-auto"><button type="submit" name="ccari" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button></div>
</form>

<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
  <thead><tr><th>No</th><th>Tanggal</th><th>Pelapor</th><th>Kategori</th><th>Judul</th><th>Status</th><th>Opsi</th></tr></thead>
  <tbody>
  <?php $n = $offset; foreach ($data as $d) { $n++; ?>
    <tr>
      <td><?= $n ?></td>
      <td><?= tgl_indo($d['waktu'], true) ?></td>
      <td><?= h($d['nama']) ?></td>
      <td><?= h($d['kategori']) ?></td>
      <td><?= h($d['judul']) ?></td>
      <td><?= badge_status($d['status']) ?></td>
      <td><div class="aksi">
        <a href="./?page=detail-pengaduan&id=<?= (int) $d['id'] ?>" class="btn btn-primary btn-sm">Tanggapi</a>
        <a href="javascript:konfirmasi(<?= (int) $d['id'] ?>)" class="btn btn-danger btn-sm" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></a></div></td>
    </tr>
  <?php } ?>
  <?php if (count($data) == 0) { ?>
    <tr><td colspan="7" class="text-center text-secondary">Tidak ada pengaduan.</td></tr>
  <?php } ?>
  </tbody>
</table>
</div>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
  <small class="text-secondary"><?= pg_info($offset, count($data), $total) ?></small>
  <?php pg_tampil($hal, $pages); ?>
</div>
<?php page_end(); ?>
