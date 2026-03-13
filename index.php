<?php
include "Mahasiswa.php";
include "MataKuliah.php";

$mahasiswa_1 = new Mahasiswa();
$makul_1 = new MataKuliah();
$makul_2 = new MataKuliah();

$makul_1->setData("A11.4309", "Basis Data");
$makul_2->setData("A11.4310", "Rekayasa Perangkat Lunak");

$mahasiswa_1->setData("A11.2024.17980", "Leon S. Kennedy", [$makul_1, $makul_2]);

echo "<pre>";
print_r($mahasiswa_1);
print_r($mahasiswa_1->nama);
print_r($mahasiswa_1->nim);
echo "</pre>";