<?php
$jmlPenduduk = $db->countWhere("penduduk");
$jmlPengumuman = $db->countWhere("pengumuman");
$jmlBaru = $db->countWhere("surat", ['status' => 'diajukan']);
$jmlProses = $db->countWhere("surat", ['status' => 'diproses']);
$terbaru = $db->sql("select s.*, p.nama from surat s join penduduk p on p.id = s.penduduk_id order by s.waktu desc limit 5");

// --- data diagram ---
$jkL = $db->countWhere("penduduk", ['jk' => 'L']);
$jkP = $db->countWhere("penduduk", ['jk' => 'P']);
$dJk = [
    ['label' => 'Laki-laki', 'nilai' => $jkL, 'warna' => '#2683c6'],
    ['label' => 'Perempuan', 'nilai' => $jkP, 'warna' => '#d63384'],
];

$dStatus = [];
$warnaStatus = ['diajukan' => '#ffc107', 'diproses' => '#0dcaf0', 'selesai' => '#198754', 'ditolak' => '#dc3545'];
foreach ($warnaStatus as $st => $w) {
    $dStatus[] = ['label' => ucfirst($st), 'nilai' => $db->countWhere("surat", ['status' => $st]), 'warna' => $w];
}

$bln = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$perBulan = [];
for ($i = 5; $i >= 0; $i--) {
    $t = strtotime("first day of -$i month");
    $perBulan[date('Y-m', $t)] = ['label' => $bln[(int) date('n', $t) - 1], 'n' => 0];
}
$awal = array_key_first($perBulan) . '-01 00:00:00';
foreach ($db->sql("select date_format(waktu, '%Y-%m') ym, count(*) c from surat where waktu >= ? group by ym", [$awal]) as $r) {
    if (isset($perBulan[$r['ym']])) { $perBulan[$r['ym']]['n'] = (int) $r['c']; }
}
?>
<?php page_header('Selamat Datang, ' . $namaUser); ?>

      <div class="row">
        <div class="col-6 col-lg-3">
          <div class="small-box text-bg-primary">
            <i class="bi bi-people sb-icon"></i>
            <div class="inner"><h3><?= $jmlPenduduk ?></h3><p>Penduduk</p></div>
            <a href="./?page=penduduk" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">Kelola data <i class="bi bi-link-45deg"></i></a>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="small-box text-bg-success">
            <i class="bi bi-megaphone sb-icon"></i>
            <div class="inner"><h3><?= $jmlPengumuman ?></h3><p>Pengumuman</p></div>
            <a href="./?page=pengumuman" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">Kelola data <i class="bi bi-link-45deg"></i></a>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="small-box text-bg-warning">
            <i class="bi bi-envelope-paper sb-icon"></i>
            <div class="inner"><h3><?= $jmlBaru ?></h3><p>Surat Baru</p></div>
            <a href="./?page=surat&status=diajukan" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">Lihat <i class="bi bi-link-45deg"></i></a>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="small-box text-bg-info">
            <i class="bi bi-hourglass-split sb-icon"></i>
            <div class="inner"><h3><?= $jmlProses ?></h3><p>Surat Diproses</p></div>
            <a href="./?page=surat&status=diproses" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">Lihat <i class="bi bi-link-45deg"></i></a>
          </div>
        </div>
      </div>

      <!-- Diagram (3 kartu, tinggi sama) -->
      <div class="row">
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card h-100">
            <div class="card-header"><h3 class="card-title">Data Penduduk</h3></div>
            <div class="card-body chart-body"><?= chart_donut($dJk, 'Penduduk') ?></div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card h-100">
            <div class="card-header"><h3 class="card-title">Status Permohonan Surat</h3></div>
            <div class="card-body chart-body"><?= chart_donut($dStatus, 'Surat') ?></div>
          </div>
        </div>
        <div class="col-lg-4 col-md-12 mb-4">
          <div class="card h-100">
            <div class="card-header"><h3 class="card-title">Data Permohonan Surat</h3></div>
            <div class="card-body chart-body"><?= chart_bar(array_column($perBulan, 'label'), array_column($perBulan, 'n'), '#2683c6') ?></div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Permohonan Surat Terbaru</h3>
          <div class="card-tools"><a href="./?page=surat" class="btn btn-outline-secondary btn-sm">Lihat semua</a></div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
          <table class="table table-striped table-hover mb-0 tbl-terbaru">
  <thead>
            <tr><th>Tanggal</th><th>Pemohon</th><th>Jenis Surat</th><th>Status</th></tr>
  </thead>
  <tbody>
            <?php foreach ($terbaru as $d) { ?>
              <tr>
                <td class="t-tgl"><?= tgl_indo($d['waktu']) ?></td>
                <td class="t-nama"><?= h($d['nama']) ?></td>
                <td class="t-jenis"><a href="./?page=detail-surat&id=<?= (int) $d['id'] ?>"><?= h($d['jenis']) ?></a></td>
                <td class="t-status"><?= badge_status($d['status']) ?></td>
              </tr>
            <?php } ?>
            <?php if (count($terbaru) == 0) { ?>
              <tr><td colspan="4" class="t-kosong text-center text-secondary">Belum ada permohonan surat.</td></tr>
            <?php } ?>
  </tbody>
</table>
          </div>
        </div>
      </div>
<?php page_footer(); ?>