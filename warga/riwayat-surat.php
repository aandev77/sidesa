<?php
page_start('Riwayat Surat', 'Riwayat Permohonan Surat Saya');
$data = $pendudukId ? $db->sql("select * from surat where penduduk_id = ? order by waktu desc", [$pendudukId]) : [];
?>
<div class="table-responsive">
<table class="table table-striped table-hover">
  <thead>
  <tr><th>No</th><th>Tanggal</th><th>Jenis Surat</th><th>Keperluan</th><th>Status</th><th>Catatan</th></tr>
  </thead>
  <tbody>
  <?php
  $n = 0;
  foreach ($data as $d) {
      $n++;
      ?>
      <tr>
        <td><?= $n ?></td>
        <td><?= tgl_indo($d['waktu'], true) ?></td>
        <td><?= h($d['jenis']) ?></td>
        <td><?= h($d['keperluan']) ?></td>
        <td><?= badge_status($d['status']) ?></td>
        <td><?= h($d['catatan']) ?>
          <?php if ($d['status'] == 'selesai') { ?><div class="small text-success">Surat siap, silakan ambil di kantor desa.</div><?php } ?>
        </td>
      </tr>
  <?php } ?>
  <?php if ($n == 0) { ?>
    <tr><td colspan="6" class="text-center text-secondary">Belum ada permohonan surat. <a href="./?page=ajukan-surat">Ajukan sekarang</a></td></tr>
  <?php } ?>
  </tbody>
</table>
</div>
<?php page_end(); ?>
