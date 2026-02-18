<!-- https://www.php.net/manual/en/language.types.string.php -->


<?php

        ////////////////// manipulasi string ///////////////////////
        $teks = "Halo, selamat datang di dunia PHP!";
        echo "Panjang string: " . strlen($teks) . "<br>";
        echo "Kata-kata: " . str_word_count($teks) . "<br>";
        echo "Teks setelah diubah ke huruf besar: " . strtoupper($teks) . "<br>";
        echo "Teks setelah diubah ke huruf kecil: " . strtolower($teks) . "<br>";

        echo "Posisi kata 'dunia': " . strpos($teks, "dunia") . "<br>";
        echo "mengganti kata halo" . str_replace("halo", "hi" , $teks) . "<br>";
        echo "menghitung jumlah kata di string" . str_word_count($teks) . "<br>";
