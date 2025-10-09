<?php
session_start();

// Mengatur sesi
$_SESSION['nama_user'] = "Budi";
$_SESSION['waktu_login'] = date("Y-m-d H:i:s");

// Mengatur cookie (berlaku 3 hari)
setcookie("last_visit", date("Y-m-d H:i:s"), time() + (86400 * 3));

echo "Sesi dan cookie telah diatur.<br><br>";

// Menampilkan data sesi
echo "Data Sesi:<br>";
echo "Nama User: " . $_SESSION['nama_user'] . "<br>";
echo "Waktu Login: " . $_SESSION['waktu_login'] . "<br><br>";

// Menampilkan data cookie
echo "Data Cookie:<br>";
if (isset($_COOKIE['last_visit'])) {
    echo "Kunjungan terakhir: " . $_COOKIE['last_visit'];
} else {
    echo "Ini adalah kunjungan pertama Anda.";
}
?>
