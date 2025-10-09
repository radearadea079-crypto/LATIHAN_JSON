<?php
function bagi($pembilang, $penyebut) {
    if ($penyebut == 0) {
        throw new Exception("Pembagian dengan nol tidak diperbolehkan!");
    }
    return $pembilang / $penyebut;
}

try {
    echo "Hasil 10 ÷ 2 = " . bagi(10, 2) . "<br>";
    echo "Hasil 10 ÷ 0 = " . bagi(10, 0);
} catch (Exception $e) {
    echo "Terjadi kesalahan: " . $e->getMessage();
}
?>
