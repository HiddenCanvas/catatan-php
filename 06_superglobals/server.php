<?php
/*
=========================================================
$_SERVER
=========================================================

Berisi informasi server & request.
*/

echo "<h2>Contoh \$_SERVER</h2>";

echo "Server Name: " . $_SERVER['SERVER_NAME'] . "<br>";
echo "Request Method: " . $_SERVER['REQUEST_METHOD'] . "<br>";
echo "Script Name: " . $_SERVER['SCRIPT_NAME'] . "<br>";
echo "User Agent: " . ($_SERVER['HTTP_USER_AGENT'] ?? '') . "<br>";
echo "IP Address: " . $_SERVER['REMOTE_ADDR'] . "<br>";

/*
Syntax Penting:
$_SERVER['REQUEST_METHOD']
$_SERVER['REMOTE_ADDR']
$_SERVER['HTTP_USER_AGENT']
*/
