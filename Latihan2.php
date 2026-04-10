<?php
echo "<h1>Operator Assignment</h1><br>";
$x = 10; //Nilai awal 
echo "Nilai awal x = $x <br><br>";
// Penjumlahan
$a = $x;
$a += 5; // x = x + 5
echo "x += 5, hasilnya $a <br>";
// Pengurangan
$b = $x;
$b -= 3; // x = x - 3
echo "x -= 3, hasilnya $b <br>";
// Perkalian
$c = $x;
$c *= 2; // x = x * 2
echo "x *= 2, hasilnya $c <br>";
// Pembagian
$d = $x;
$d /= 4; // x = x / 4
echo "x /= 4, hasilnya $d <br>";
// Modulus
$e = $x;
$e %= 3; // x = x % 3
echo "x %= 3, hasilnya $e <br>";   
// Pangkat (PHP 5.6+)
$f = $x;
$f **= 2; // x = x ** 2
echo "x **= 2, hasilnya $f <br>";
// Penggabungan string
$teks = "Belajar";
$teks .= " PHP"; // teks = teks . " PHP"
echo "<br>Operator .=  $teks <br>";
?>