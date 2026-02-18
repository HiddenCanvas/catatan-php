<?php
/*
=========================================================
$_COOKIE
=========================================================

Menyimpan data di browser user.
*/

echo "<h2>Contoh \$_COOKIE</h2>";

setcookie("user", "CuyCookie", time() + 3600);

if (isset($_COOKIE['user'])) {
    echo "Cookie user: " . $_COOKIE['user'];
} else {
    echo "Cookie belum tersedia. Refresh halaman.";
}

/*
Syntax Penting:
setcookie(name, value, expire)
$_COOKIE['key']
*/
