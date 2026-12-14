<?php
// Nama: MUhammad Iqbal Zulkarnain
// Kelas: X RPL
// Tanggal: 2026-07-07

$siswa = [
    "nama" => "Budi",
    "kelas" => "XI RPL",
    "umur" => 16,
    "sekolah" => "SMK ISFI Banjarmasin",
    "lulus" => false
];

$status = $siswa["lulus"] === false ? "Belum Lulus" : "Lulus";

echo "Nama: $siswa[nama] \n";
echo "Kelas: $siswa[kelas] \n";
echo "Umur: $siswa[umur] \n";
echo "Sekolah: $siswa[sekolah] \n";
echo "Lulus: $status \n";
?>