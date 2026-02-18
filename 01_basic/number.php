<!-- https://www.php.net/manual/en/ref.math.php -->

<?php

        // Operator dalam PHP
        $a = 10;
        $b = 20;    
        echo "Penjumlahan: " . ($a + $b) . "<br>";
        echo "Pengurangan: " . ($b - $a) . "<br>";
        echo "Perkalian: " . ($a * $b) . "<br>";
        echo "Pembagian: " . ($b / $a) . "<br>";
        echo "Modulus: " . ($b % $a) . "<br>";


///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    // Fungsi Matematika dalam PHP

    $angka1 = 7.5;
    $angka2 = 3.2;

    // Pembulatan ke atas
    echo "Pembulatan ke atas dari $angka1: " . ceil($angka1) . "<br>";

    // Pembulatan ke bawah
    echo "Pembulatan ke bawah dari $angka1: " . floor($angka1) . "<br>";

    // Pembulatan ke nilai terdekat
    echo "Pembulatan terdekat dari $angka1: " . round($angka1) . "<br>";

    // Akar kuadrat
    echo "Akar kuadrat dari $angka2: " . sqrt($angka2) . "<br>";

    // Pangkat
    echo "$angka2 pangkat 2: " . pow($angka2, 2) . "<br>";

    // Nilai maksimum
    echo "Nilai maksimum antara $angka1 dan $angka2: " . max($angka1, $angka2) . "<br>";

    // Nilai minimum
    echo "Nilai minimum antara $angka1 dan $angka2: " . min($angka1, $angka2) . "<br>";


///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    

        // perbandingan 
        $m = 15;
        $n = 20;
        echo "Equal: " . ($m == $n ? "true" : "false") . "<br>";
        echo "Not Equal: " . ($m != $n ? "true" : "false") . "<br>";
        echo "Greater Than: " . ($m > $n ? "true" : "false") . "<br>";
        echo "Less Than: " . ($m < $n ? "true" : "false") . "<br>";
        echo "Greater Than or Equal: " . ($m >= $n ? "true" : "false") . "<br>";
        echo "Less Than or Equal: " . ($m <= $n ? "true" : "false") . "<br>";   

