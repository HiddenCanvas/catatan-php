<?php

$nilai = 85;

$grade = match(true) {
    $nilai >= 90 => "A",
    $nilai >= 80 => "B",
    $nilai >= 70 => "C",
    default => "D"
};

echo $grade;
// match expression mirip dengan switch case, namun lebih fleksibel dan lebih mudah dibaca
// match expression juga bisa mengembalikan nilai, sehingga bisa langsung di assign ke variabel
