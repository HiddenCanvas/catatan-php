<?php 

// manipulasi string
$teks = "Halo, selamat datang di dunia PHP!";
echo "Panjang string : " . strlen($teks) . "<br>";
echo "Jumlah kata : " . str_word_count($teks) . "<br>";
echo "Teks setelah diubah jadi FULLL CAPS :" . strtoupper($teks) . "<br>";
echo "Teks kalau diubah jadi full kecil : " . strtolower($teks) . "<br>" ;
echo "posisi kata  (dunia) ada di index ke berapa : " . strpos($teks , "dunia") . "<br>";
echo "mengganti kata halo jadi hi : " . str_replace("Halo", "Hi" , $teks) . "<br>";
echo "menghitung jumlah kata di string : " . str_word_count($teks) . "<br>";
