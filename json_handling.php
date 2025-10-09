<?php
$siswa = array(
    "nama" => "Budi",
    "umur" => 17,
    "kelas" => "XI IPA 2",
    "hobi" => array("membaca", "berenang", "bermain gitar")
);

$json_siswa = json_encode($siswa);
echo "Data JSON: " . $json_siswa . "<br><br>";

$decoded_siswa = json_decode($json_siswa, true);
echo "Data setelah di-decode:<br>";
print_r($decoded_siswa);
?>
