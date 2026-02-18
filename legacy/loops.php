<?php

// Looping dalam PHP
for ($i = 1; $i <= 5; $i++) {
    echo "Perulangan ke-$i<br>";
}
echo "<br>";
$buah = ["apel", "jeruk", "pisang"];
foreach ($buah as $item) {
    echo "Buah: " . $item . "<br>";
}
echo "<br>";
$i = 1;
while ($i <= 5) {
    echo "While Perulangan ke-$i<br>";
    $i++;
}
echo "<br>";
$j = 1;
do {
    echo "Do-While Perulangan ke-$j<br>";
    $j++;
} while ($j <= 5);
?>
