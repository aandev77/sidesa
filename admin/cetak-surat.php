<?php
/* Halaman cetak surat (tanpa layout panel). Dipanggil dari admin/index.php */
$id = (int) ($_GET['id'] ?? 0);
$r = $id > 0 ? $db->sql("select s.*, p.nik, p.nama, p.jk, p.tempat_lahir, p.tgl_lahir, p.alamat, p.rt, p.rw, p.agama, p.pekerjaan, p.status_kawin
    from surat s join penduduk p on p.id = s.penduduk_id where s.id = ? and s.status = 'selesai'", [$id]) : [];
if (count($r) == 0) {
    die("Surat tidak ditemukan atau belum berstatus selesai.");
}
$s = $r[0];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?= h($s['jenis']) ?> - <?= h($s['nama']) ?></title>
  <style>
    body { font-family: "Times New Roman", serif; font-size: 12pt; margin: 2cm; color: #000; }
    .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 20px; line-height: 1.3; }
    .kop h2, .kop h3 { margin: 0; text-transform: uppercase; }
    .judul { text-align: center; margin: 20px 0; }
    .judul h3 { margin: 0; text-decoration: underline; text-transform: uppercase; }
    table.data td { padding: 2px 6px; vertical-align: top; }
    .ttd { margin-top: 40px; float: right; text-align: center; width: 250px; }
    @media print { .noprint { display: none; } body { margin: 0; } }
  </style>
</head>
<body>
  <p class="noprint"><button onclick="window.print()">Cetak</button></p>

  <div class="kop">
    <h2>Pemerintah Desa</h2>
  </div>

  <div class="judul">
    <h3><?= h($s['jenis']) ?></h3>
    <div>Nomor: <?= str_pad($s['id'], 3, '0', STR_PAD_LEFT) ?>/<?= date('Y', strtotime($s['waktu'])) ?></div>
  </div>

  <p>Yang bertanda tangan di bawah ini Kepala Desa, menerangkan bahwa:</p>

  <table class="data">
    <tr><td>Nama</td><td>:</td><td><?= h($s['nama']) ?></td></tr>
    <tr><td>NIK</td><td>:</td><td><?= h($s['nik']) ?></td></tr>
    <tr><td>Tempat/Tgl. Lahir</td><td>:</td><td><?= h($s['tempat_lahir']) ?>, <?= tgl_indo($s['tgl_lahir']) ?></td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td><?= $s['jk'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td></tr>
    <tr><td>Agama</td><td>:</td><td><?= h($s['agama']) ?></td></tr>
    <tr><td>Status Perkawinan</td><td>:</td><td><?= h($s['status_kawin']) ?></td></tr>
    <tr><td>Pekerjaan</td><td>:</td><td><?= h($s['pekerjaan']) ?></td></tr>
    <tr><td>Alamat</td><td>:</td><td><?= h($s['alamat']) ?>, RT <?= h($s['rt']) ?>/RW <?= h($s['rw']) ?></td></tr>
  </table>

  <p>Orang tersebut benar-benar penduduk desa ini. Surat ini dibuat untuk keperluan: <b><?= h($s['keperluan']) ?></b>.</p>
  <p>Demikian surat ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>

  <div class="ttd">
    <?= tgl_indo(date('Y-m-d')) ?><br>
    Kepala Desa<br><br><br><br>
    <b><u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u></b>
  </div>
</body>
</html>
