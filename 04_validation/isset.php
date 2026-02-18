<?php
// isset.php
// isset() mengecek apakah variabel ada dan tidak NULL

$name = "Cuy";
$age = null;

echo "Cek isset():\n";

var_dump(isset($name)); // true
var_dump(isset($age));  // false
var_dump(isset($not_defined)); // false

// Real case form
if (isset($_POST['username'])) {
    echo "Username dikirim\n";
}
