<?php
$frole = $_GET['role'] ?? '';
$tcari = trim($_POST['tcari'] ?? $_GET['tcari'] ?? '');
$_GET['tcari'] = $tcari;
$per = 20;

$where = []; $par = [];
if (in_array($frole, ['admin', 'warga'])) { $where[] = "role = ?"; $par[] = $frole; }
if ($tcari !== '') { $where[] = "(nama like ? or aksi like ? or keterangan like ?)"; array_push($par, "%$tcari%", "%$tcari%", "%$tcari%"); }
$w = count($where) ? " where " . implode(" and ", $where) : "";

$total = (int) $db->sql("select count(*) c from log_aktivitas" . $w, $par)[0]['c'];
[$hal, $offset, $pages] = pg_hitung($total, $per);
$data = $db->sql("select * from log_aktivitas" . $w . " order by waktu desc, id desc limit " . (int) $per . " offset " . (int) $offset, $par);

// warna lencana aksi: gagal/hapus merah, login/logout abu, selebihnya biru
function badge_aksi($aksi)
{
    $a = mb_strtolower($aksi);
    $w = (strpos($a, 'gagal') !== false || strpos($a, 'hapus') !== false || strpos($a, 'lepas') !== false) ? 'danger'
        : ((strpos($a, 'login') !== false || strpos($a, 'logout') !== false) ? 'secondary' : 'primary');
    return '<span class="badge text-bg-' . $w . '">' . h($aksi) . '</span>';
}

page_start('Log Aktivitas', 'Riwayat Aktivitas Pengguna');
?>
<form method="post" action="./?page=log-aktivitas&role=<?= urlencode($frole) ?>" class="row g-2 mb-3">
  <div class="col-12 col-lg-auto">
    <a href="./?page=log-aktivitas" class="btn <?= $frole === '' ? 'btn-primary' : 'btn-outline-secondary' ?>">Semua</a>
    <a href="./?page=log-aktivitas&role=admin" class="btn <?= $frole === 'admin' ? 'btn-primary' : 'btn-outline-secondary' ?>">Admin</a>
    <a href="./?page=log-aktivitas&role=warga" class="btn <?= $frole === 'warga' ? 'btn-primary' : 'btn-outline-secondary' ?>">Warga</a>
  </div>
  <div class="col-sm-6 col-md-4 ms-lg-auto"><input type="text" name="tcari" class="form-control" placeholder="Cari pengguna, aksi, atau keterangan..." value="<?= h($tcari) ?>"></div>
  <div class="col-auto"><button type="submit" name="ccari" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button></div>
</form>

<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
  <thead><tr><th>Waktu</th><th>Pengguna</th><th>Peran</th><th>Aksi</th><th>Keterangan</th><th>IP</th></tr></thead>
  <tbody>
  <?php foreach ($data as $d) { ?>
    <tr>
      <td class="text-nowrap"><?= tgl_indo($d['waktu'], true) ?></td>
      <td><?= h($d['nama']) ?></td>
      <td><?= $d['role'] ? h(ucfirst($d['role'])) : '<span class="text-secondary">-</span>' ?></td>
      <td><?= badge_aksi($d['aksi']) ?></td>
      <td><?= h($d['keterangan']) ?></td>
      <td class="text-secondary"><?= h($d['ip']) ?></td>
    </tr>
  <?php } ?>
  <?php if (count($data) == 0) { ?>
    <tr><td colspan="6" class="text-center text-secondary">Belum ada aktivitas tercatat.</td></tr>
  <?php } ?>
  </tbody>
</table>
</div>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
  <small class="text-secondary"><?= pg_info($offset, count($data), $total) ?></small>
  <?php pg_tampil($hal, $pages); ?>
</div>
<?php page_end(); ?>
