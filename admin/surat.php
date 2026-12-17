<?php
$fstatus = $_GET['status'] ?? '';
$tcari = trim($_POST['tcari'] ?? $_GET['tcari'] ?? '');
$_GET['tcari'] = $tcari; // supaya kata kunci terbawa ke halaman berikutnya
$validStatus = ['diajukan', 'diproses', 'selesai', 'ditolak'];
$per = 10;

$where = []; $par = [];
if (in_array($fstatus, $validStatus)) { $where[] = "s.status = ?"; $par[] = $fstatus; }
if ($tcari !== '') { $where[] = "(p.nama like ? or s.jenis like ?)"; $par[] = "%$tcari%"; $par[] = "%$tcari%"; }
$w = count($where) ? " where " . implode(" and ", $where) : "";

$total = (int) $db->sql("select count(*) c from surat s join penduduk p on p.id = s.penduduk_id" . $w, $par)[0]['c'];
[$hal, $offset, $pages] = pg_hitung($total, $per);
$data = $db->sql("select s.*, p.nama from surat s join penduduk p on p.id = s.penduduk_id" . $w
    . " order by s.waktu desc limit " . (int) $per . " offset " . (int) $offset, $par);

page_start('Permohonan Surat', 'Daftar Permohonan Surat');
?>
<script>
function konfirmasi(id) {
  if (confirm("Hapus permohonan surat ini?") == true) {
    window.location.assign("./?page=hapus-surat&id=" + id + "&token=<?= csrf_token() ?>");
  }
}
</script>
<form method="post" action="./?page=surat&status=<?= urlencode($fstatus) ?>" class="row g-2 mb-3">
  <div class="col-12 col-lg-auto">
    <a href="./?page=surat" class="btn <?= $fstatus === '' ? 'btn-primary' : 'btn-outline-secondary' ?>">Semua</a>
    <?php
    // warna sama dengan badge_status(): aktif = solid, tidak aktif = outline
    $warnaFilter = ['diajukan' => 'secondary', 'diproses' => 'warning', 'selesai' => 'success', 'ditolak' => 'danger'];
    foreach ($validStatus as $s) { ?>
      <a href="./?page=surat&status=<?= $s ?>" class="btn btn-<?= $fstatus === $s ? '' : 'outline-' ?><?= $warnaFilter[$s] ?>"><?= ucfirst($s) ?></a>
    <?php } ?>
  </div>
  <div class="col-sm-6 col-md-4 ms-lg-auto"><input type="text" name="tcari" class="form-control" placeholder="Cari pemohon atau jenis surat..." value="<?= h($tcari) ?>"></div>
  <div class="col-auto"><button type="submit" name="ccari" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button></div>
</form>

<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
  <thead>
  <tr><th>No</th><th>Tanggal</th><th>Pemohon</th><th>Jenis Surat</th><th>Status</th><th>Opsi</th></tr>
  </thead>
  <tbody>
  <?php $n = $offset; foreach ($data as $d) { $n++; ?>
      <tr>
        <td><?= $n ?></td>
        <td><?= tgl_indo($d['waktu'], true) ?></td>
        <td><?= h($d['nama']) ?></td>
        <td><?= h($d['jenis']) ?></td>
        <td><?= badge_status($d['status']) ?></td>
        <td><div class="aksi">
          <a href="./?page=detail-surat&id=<?= (int) $d['id'] ?>" class="btn btn-primary btn-sm">Proses</a>
          <?php if ($d['status'] == 'selesai') { ?>
            <a href="./?page=cetak-surat&id=<?= (int) $d['id'] ?>" target="_blank" class="btn btn-outline-secondary btn-sm" title="Cetak"><i class="bi bi-printer"></i> Cetak</a>
          <?php } ?>
          <a href="javascript:konfirmasi(<?= (int) $d['id'] ?>)" class="btn btn-danger btn-sm" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></a></div></td>
      </tr>
  <?php } ?>
  <?php if (count($data) == 0) { ?>
    <tr><td colspan="6" class="text-center text-secondary">Tidak ada permohonan surat.</td></tr>
  <?php } ?>
  </tbody>
</table>
</div>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
  <small class="text-secondary"><?= pg_info($offset, count($data), $total) ?></small>
  <?php pg_tampil($hal, $pages); ?>
</div>
<?php page_end(); ?>