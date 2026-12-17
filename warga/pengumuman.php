<?php
$data = $db->sql("select * from pengumuman order by waktu desc");
page_header('Pengumuman');
?>
<?php foreach ($data as $d) { ?>
  <div class="card mb-3">
    <div class="card-header">
      <h3 class="card-title"><?= h($d['judul']) ?></h3>
      <div class="card-tools text-secondary small"><?= tgl_indo($d['waktu'], true) ?> WIB</div>
    </div>
    <div class="card-body"><?= nl2br(h($d['isipengumuman'])) ?></div>
  </div>
<?php } ?>
<?php if (count($data) == 0) { ?>
  <div class="card"><div class="card-body text-center text-secondary">Belum ada pengumuman.</div></div>
<?php } ?>
<?php page_footer(); ?>
