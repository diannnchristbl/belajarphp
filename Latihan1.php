<?php
echo "<h1>Variabel dan Tipe data</h1><br>";
$a = 5; //integer
$b = 2.5; //float
$komentar = "Selamat Datang di pemrograman web ";   //string
$status = true; //boolean
$buah = ["apel", "jeruk", "mangga"]; //array
$kosong = null; //null

// Menampilkan dengan echo
echo "Nilai variabel a adalah = $a <br>";
echo "Nilai variabel b adalah = $b <br>";
echo "Nilai variabel komentar adalah = $komentar <br>";
echo "<hr>";
// Menampilakan Boolean
echo "Nilai variabel status (boolean) adalah = ";
var_dump(value: $status);
echo "<br></br>";
// Menampilkan Array
echo "Nilai variabel buah (array) adalah : <br>";
echo "Isi Variabel array buah adalah : <br>";
echo "<pre>";
print_r(value: $buah);
echo "</pre>";
// Menampilkan Null
echo "Nilai variabel kosong (null) adalah = ";
var_dump(value: $kosong);
?>