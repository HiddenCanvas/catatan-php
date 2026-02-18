<?php

$colors = ["red", "green", "blue"];
echo $colors[1];

$ages = [];
$ages[] = 25; // masukkan 25 ke index terakhir
$ages[] = 30; // masukkan 30 ke index terakhir
echo "\nAge: " . $ages[0]; // menampilkan index ke 0

$ages[1] = 35; // mengubah (bukan menambah) index ke 1 menjadi 35
echo "\nAge: " . $ages[1]; // menampilkan index ke 1

$ages[] = 40; 
echo "\nAge: " . $ages[2];


