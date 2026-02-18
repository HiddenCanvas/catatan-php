<?php

// ternary operator ( ? : ) adalah operator yang digunakan untuk membuat kondisi sederhana dalam satu baris kode.
// rumusnya
// (kondisi ? nilai_jika_benar : nilai_jika_salah);
// ini contohnya

// Regular 
$umur = 20;
$status = ($umur >= 18) ? "Dewasa" : "Anak-anak";
echo $status;

// 1. Evaluasi kondisi ($umur >= 18)
// 2. Jika true → ambil nilai sebelum :
// 3. Jika false → ambil nilai setelah :

// Shorthand 
$hasil = $nilai ?: "Default";
// Jika $nilai truthy → pakai $nilai
// Jika falsy → pakai "Default"

$hasil = $nilai ?: "Default";
// Kalau $nilai ada isinya → pakai $nilai
// Kalau kosong → pakai "Default"


//⚠️ Yang dianggap kosong oleh ?::

// ""
// 0
// false
// null
// []