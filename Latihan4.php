<?php
$a = 3;
$b = 5;

echo "<h1>Operator Perbandingan & Logika (var_dump)</h1>";

echo "a = $a <br>";
echo "b = $b <br><br>";

echo "a == b : "; var_dump($a == $b); echo "<br>"; 
echo "a != b : "; var_dump($a != $b); echo "<br>"; 
echo "a > b : "; var_dump($a > $b); echo "<br>"; 
echo "a < b : "; var_dump($a < $b); echo "<br><br>";

echo "(a != b) && (a < b) : "; var_dump(($a != $b) && ($a < $b)); echo "<br>";
echo "(a != b) || (a < b) : "; var_dump(($a != $b) || ($a < $b)); echo "<br>";
?>