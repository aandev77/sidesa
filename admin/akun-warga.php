<?php
/* Kelola akun warga: lihat dan hapus akun (data penduduk tidak ikut terhapus). */
$tcari = trim($_POST['tcari'] ?? $_GET['tcari'] ?? '');
$_GET['tcari'] = $tcari;
$per = 10;
$dasar = "from users u left join penduduk p on p.id = u.penduduk_id where u.role = 'warga'";
$par = [];
if ($tcari !== '') {
    $dasar .= " and (u.user like ? or p.nama like ? or p.nik like ?)";
    $par = ["%$tcari%", "%$tcari%", "%$tcari%"];
}
$total = (int) $db->sql("select count(*) c " . $dasar, $par)[0]['c'];
[$hal, $offset, $pages] = pg_hitung($total, $per);
$data = $db->sql("select u.id, u.user, p.nik, p.nama " . $dasar . " order by u.user limit " . (int) $per . " offset " . (int) $offset, $par);

page_start('Akun Warga', 'Daftar Akun Warga');
?>
<script>
function konfirmasi(id) {
  if (confirm("Hapus akun ini? Data penduduk tidak ikut terhapus.") == true) {
    window.location.assign("./?page=hapus-akun&id=" + id + "&token=<?= csrf_token() ?>");
  }
}
</script>
<form method="post" action="./?page=akun-warga" class="row g-2 mb-3">
  <div class="col-sm-6 col-md-4"><input type="text" name="tcari" class="form-control" placeholder="Cari username, nama, atau NIK..." value="<?= h($tcari) ?>"></div>
  <div class="col-auto">
    <button type="submit" name="ccari" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
    <?php if ($tcari !== '') { ?><a href="./?page=akun-warga" class="btn btn-outline-secondary">Reset</a><?php } ?>
  </div>
</form>

<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
  <thead>
  <tr><th>No</th><th>Username</th><th>Nama</th><th>NIK</th><th>Opsi</th></tr>
  </thead>
  <tbody>
  <?php $n = $offset; foreach ($data as $d) { $n++; ?>
    <tr>
      <td><?= $n ?></td>
      <td><?= h($d['user']) ?></td>
      <td><?= h($d['nama']) ?></td>
      <td><?= h($d['nik']) ?></td>
      <td><div class="aksi">
        <a href="javascript:konfirmasi(<?= (int) $d['id'] ?>)" class="btn btn-danger btn-sm" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></a></div></td>
    </tr>
  <?php } ?>
  <?php if (count($data) == 0) { ?>
    <tr><td colspan="5" class="text-center text-secondary">Tidak ada akun warga<?= $tcari !== '' ? ' untuk kata kunci <b>' . h($tcari) . '</b>' : '' ?>.</td></tr>
  <?php } ?>
  </tbody>
</table>
</div>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
  <small class="text-secondary"><?= pg_info($offset, count($data), $total) ?></small>
  <?php pg_tampil($hal, $pages); ?>
</div>
<?php page_end(); ?>
