<?php
echo "<h2>Program Penghitung Luas & Keliling Bangun Datar</h2>";

// 1. Segitiga Siku-siku
$alas = 6; $tinggi = 8; $miring = 10;
$luas_segitiga = 0.5 * $alas * $tinggi;
$keliling_segitiga = $alas + $tinggi + $miring;

echo "<h3>1. Segitiga Siku-siku</h3>";
echo "Alas: $alas, Tinggi: $tinggi <br>";
echo "Luas: $luas_segitiga <br> Keliling: $keliling_segitiga <hr>";

// 2. Persegi
$sisi = 5;
$luas_persegi = $sisi * $sisi;
$keliling_persegi = 4 * $sisi;

echo "<h3>2. Persegi</h3>";
echo "Sisi: $sisi <br>";
echo "Luas: $luas_persegi <br> Keliling: $keliling_persegi <hr>";

// 3. Persegi Panjang
$panjang = 10; $lebar = 4;
$luas_pp = $panjang * $lebar;
$keliling_pp = 2 * ($panjang + $lebar);

echo "<h3>3. Persegi Panjang</h3>";
echo "Panjang: $panjang, Lebar: $lebar <br>";
echo "Luas: $luas_pp <br> Keliling: $keliling_pp <hr>";

// 4. Lingkaran
$r = 7;
$luas_lingkaran = pi() * $r * $r;
$keliling_lingkaran = 2 * pi() * $r;

echo "<h3>4. Lingkaran</h3>";
echo "Jari-jari: $r <br>";
echo "Luas: " . number_format($luas_lingkaran, 2) . "<br>";
echo "Keliling: " . number_format($keliling_lingkaran, 2) . "<hr>";
?>