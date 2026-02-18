<?php
// regex_validation.php

$username = "user_123";

if (preg_match("/^[a-zA-Z0-9_]{5,20}$/", $username)) {
    echo "Username valid";
} else {
    echo "Username tidak valid";
}
// Penjelasan regex:
// ^ : Awal string
// [a-zA-Z0-9_] : Karakter yang diizinkan (huruf, angka, underscore)
// {5,20} : Panjang minimal 5 karakter dan maksimal 20 karakter     
// $ : Akhir string 
