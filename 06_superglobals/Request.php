<?php
/*
=========================================================
$_REQUEST
=========================================================

Gabungan dari:
$_GET + $_POST + $_COOKIE
*/

echo "<h2>Contoh \$_REQUEST</h2>";

$data = $_REQUEST['nama'] ?? 'Tidak ada';

echo "Nama: " . htmlspecialchars($data);

echo "<hr>";
print_r($_REQUEST);

/*
Jarang dipakai di production karena
tidak jelas sumber datanya (GET atau POST).
Lebih aman gunakan GET atau POST langsung.
*/
