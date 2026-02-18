<?php
session_start();

/*
=========================================================
$_SESSION
=========================================================

Digunakan untuk menyimpan data user
selama user masih aktif (login).
*/

echo "<h2>Contoh \$_SESSION</h2>";

$_SESSION['username'] = "Cuy";

echo "Session username: " . $_SESSION['username'];

echo "<hr>";

echo "<a href='session.php?hapus=1'>Hapus Session</a>";

if (isset($_GET['hapus'])) {
    session_destroy();
    echo "<br>Session dihapus";
}

/*
Syntax Penting:
session_start()
$_SESSION['key']
session_destroy()
*/
