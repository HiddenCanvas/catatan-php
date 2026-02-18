<?php
// is_null.php
// is_null() hanya true jika nilai benar-benar NULL

$data1 = null;
$data2 = "";
$data3 = 0;

echo "Cek is_null():\n";

var_dump(is_null($data1)); // true
var_dump(is_null($data2)); // false
var_dump(is_null($data3)); // false

// Real case
$email = null;

if (is_null($email)) {
    echo "Email belum diisi\n";
}
