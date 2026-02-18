<?php

$a = $b ?? $c;
// Jika $b ada dan tidak null, maka $a akan berisi nilai $b
// Jika $b tidak ada atau null, maka $a akan berisi nilai $c


// Sama dengan isset cuman isset itu contoh lama
$a = isset($b) ? $b : $c;


// Contoh real case

// Mengambil data dari array, jika tidak ada maka gunakan nilai default
$data = ["name" => "Andi"];
$name = $data["name"] ?? "Guest"; // Hasil: "Andi"
$age = $data["age"] ?? 18;         // Hasil: 18
echo "Nama: $name, Umur: $age\n";


// kalau  ?? itu null coalescing tapi kalau ?: itu ternary operator, bedanya kalau ternary operator itu dia akan mengecek apakah variabelnya ada atau tidak, 
// kalau null coalescing itu dia akan mengecek apakah variabelnya ada dan tidak null, jadi kalau variabelnya ada tapi nilainya null maka null coalescing akan menganggapnya sebagai tidak ada.

// Contoh perbedaan antara null coalescing dan ternary operator
$data = ["name" => null];

// Menggunakan null coalescing
$name = $data["name"] ?? "Guest"; // Hasil: "Guest", karena $data["name"] adalah null

// Menggunakan ternary operator
$nameTernary = isset($data["name"]) ? $data["name"] : "Guest"; // Hasil: null, karena $data["name"] ada tapi nilainya null
echo "Null Coalescing: $name\n"; // Output: Null Coalescing: Guest
echo "Ternary Operator: $nameTernary\n"; // Output: Ternary Operator:   

$username ??= "Guest";
// Jika $username tidak ada atau null, maka $username akan diisi dengan "Guest"


// perbedaan ?? dan ? 

//contoh 1 
$data = 0;

echo $data ?: "A"; // echo kan data kalau ada dan tidak  kosong 
echo $data ?? "B"; // echo kan data kalau ada dan tidak null
// Output:
// A
// 0 
