<?php
// contoh pemakaian class Database (sama seperti panduan.php di SIAKAD)
require_once 'config.php';
$db = new Database();

// menampilkan data dari tabel users
foreach ($db->show("users") as $d) {
	echo h($d['user']) . "<br>";
}

// menambahkan data
$db->insert("pengumuman", ['judul' => 'Tes', 'isipengumuman' => 'Isi tes', 'waktu' => date("Y-m-d H:i:s")]);

// mengedit data
$db->save("pengumuman", ['judul' => 'Tes edit'], ['judul' => 'Tes']);

// menghapus data
$db->del("pengumuman", ['judul' => 'Tes edit']);

// menjalankan SQL khusus (pakai tanda ? untuk nilai dari user)
$db->sql("select * from users where role = ?", ['admin']);
