<?php 
// empty.php
// Fungsi empty() mengecek apakah variabel dianggap "kosong"

$data1 = "";
$data2 = 0;
$data3 = "0";
$data4 = null;
$data5 = [];
$data6 = "Halo";

echo "Cek empty():\n";

var_dump(empty($data1)); // true
var_dump(empty($data2)); // true
var_dump(empty($data3)); // true
var_dump(empty($data4)); // true
var_dump(empty($data5)); // true
var_dump(empty($data6)); // false

// Contoh real case
$username = "";

if (empty($username)) {
    echo "Username tidak boleh kosong\n";
}
