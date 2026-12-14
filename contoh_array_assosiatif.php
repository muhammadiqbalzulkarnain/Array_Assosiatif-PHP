<?php
$siswa = [
    "nama" => "Budi",
    "nilai" => 85,
    "kelas" => "XI RPL"
];

if ($siswa["nilai"] >= 80) {
    echo $siswa["nama"] . " Lulus";
} else {
    echo $siswa["nama"] . " Tidak Lulus";
}
?>