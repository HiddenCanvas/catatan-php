<?php
// filter_var.php

$email = "test@gmail.com";

if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Email valid";
} else {
    echo "Email tidak valid";
}
// filter_var() adalah fungsi yang digunakan untuk memvalidasi atau membersihkan data dengan menggunakan filter yang telah ditentukan. Pada contoh di atas, 

// ini dari php nya sendiri 
// PHP punya engine validasi internal yang bisa digunakan untuk memvalidasi berbagai jenis data, termasuk email. Ketika kita menggunakan filter_var() dengan FILTER_VALIDATE_EMAIL,
// Engine itu mengecek string berdasarkan aturan format email resmi (RFC 5322)
// Jika cocok → return email itu
// Jika tidak cocok → return false

// FILTER_VALIDATE_EMAIL hanya cek format.

// Dia tidak cek:

// Email itu benar-benar ada

// Domain aktif

// Inbox bisa menerima email