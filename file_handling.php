<?php
$nama_file = "catatan_siswa.txt";

// Menulis ke file
$isi_file = "Ini adalah catatan siswa.\nTanggal: " . date("Y-m-d H:i:s");
file_put_contents($nama_file, $isi_file);
echo "File berhasil ditulis.<br>";

// Membaca file
$isi_file = file_get_contents($nama_file);
echo "Isi file:<br>" . nl2br($isi_file) . "<br><br>";

// Menampilkan informasi file
echo "Informasi file:<br>";
echo "Ukuran file: " . filesize($nama_file) . " bytes<br>";
echo "Waktu modifikasi terakhir: " . date("Y-m-d H:i:s", filemtime($nama_file));
?>
