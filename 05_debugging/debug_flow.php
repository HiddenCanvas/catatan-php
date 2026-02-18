<?php
// die()/exit() STOP eksekusi + tampilkan pesan debug.
// Output: "Debug info" lalu "Stopped" - script mati di sini.
// Digunakan test flow login/redirect sebelum production deploy.
$debug = "User ID: 123"; // string[12]
echo "Debug: $debug"; // output string
die("Stopped here"); // string[12] + exit code 0
?>
