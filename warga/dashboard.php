<?php
$pen = $pendudukId ? $db->get("penduduk", ['id' => $pendudukId]) : false;
$jmlSurat = $pendudukId ? $db->countWhere("surat", ['penduduk_id' => $pendudukId]) : 0;
$jmlProses = $pendudukId ? $db->countWhere("surat", ['penduduk_id' => $pendudukId, 'status' => 'diproses']) : 0;
$jmlSelesai = $pendudukId ? $db->countWhere("surat", ['penduduk_id' => $pendudukId, 'status' => 'selesai']) : 0;
$terbaru = $db->sql("select * from pengumuman order by waktu desc limit 3");
page_header('Selamat Datang, ' . $namaUser);
?>
<?php if (!$pen) { ?>
  <div class="alert alert-warning">Akun Anda belum terhubung dengan data penduduk. Hubungi perangkat desa.</div>
<?php } else { ?>
  <div class="row">
    <div class="col-12 col-md-4">
      <div class="small-box text-bg-primary">
        <i class="bi bi-envelope-paper sb-icon"></i>
        <div class="inner"><h3><?= $jmlSurat ?></h3><p>Total Pengajuan</p></div>
        <a href="./?page=riwayat-surat" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">Lihat riwayat <i class="bi bi-link-45deg"></i></a>
      </div>
    </div>
    <div class="col-6 col-md-4">
      <div class="small-box text-bg-info">
        <i class="bi bi-hourglass-split sb-icon"></i>
        <div class="inner"><h3><?= $jmlProses ?></h3><p>Sedang Diproses</p></div>
        <a href="./?page=riwayat-surat" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">Lihat <i class="bi bi-link-45deg"></i></a>
      </div>
    </div>
    <div class="col-6 col-md-4">
      <div class="small-box text-bg-success">
        <i class="bi bi-check2-circle sb-icon"></i>
        <div class="inner"><h3><?= $jmlSelesai ?></h3><p>Selesai</p></div>
        <a href="./?page=riwayat-surat" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">Lihat <i class="bi bi-link-45deg"></i></a>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-6">
      <div class="card h-100 mb-4">
        <div class="card-header"><h3 class="card-title">Data Diri</h3></div>
        <div class="card-body">
          <table class="table table-borderless table-sm mb-2">
            <tr><th style="width:140px">NIK</th><td><?= h($pen['nik']) ?></td></tr>
            <tr><th>Nama</th><td><?= h($pen['nama']) ?></td></tr>
            <tr><th>Alamat</th><td><?= h($pen['alamat']) ?>, RT <?= h($pen['rt']) ?>/RW <?= h($pen['rw']) ?></td></tr>
            <tr><th>Pekerjaan</th><td><?= h($pen['pekerjaan']) ?></td></tr>
          </table>
          <p class="form-text mb-0">Jika ada data yang keliru, hubungi perangkat desa untuk perbaikan.</p>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card h-100 mb-4">
        <div class="card-header"><h3 class="card-title">Pengumuman Terbaru</h3>
          <div class="card-tools"><a href="./?page=pengumuman" class="btn btn-outline-secondary btn-sm">Lihat semua</a></div>
        </div>
        <div class="card-body">
          <?php foreach ($terbaru as $d) { ?>
            <div class="mb-3">
              <div class="fw-semibold"><?= h($d['judul']) ?></div>
              <div class="form-text mt-0 mb-1"><?= tgl_indo($d['waktu']) ?></div>
              <div class="text-secondary"><?= h(mb_strimwidth($d['isipengumuman'], 0, 140, '...')) ?></div>
            </div>
          <?php } ?>
          <?php if (count($terbaru) == 0) { ?><p class="text-center text-secondary mb-0">Belum ada pengumuman.</p><?php } ?>
        </div>
      </div>
    </div>
  </div>
<?php } ?>
<?php page_footer(); ?>
