<?php
// HTTP Basic Auth - browser popup login.
// Output: 401 Unauthorized atau "Welcome admin".
// Digunakan admin panel/API protection tanpa database.
if (!isset($_SERVER['PHP_AUTH_USER']) || // string[5] username
    $_SERVER['PHP_AUTH_USER'] !== 'admin' || // comparison
    $_SERVER['PHP_AUTH_PW'] !== 'pass123') { // string[7] password
    header('WWW-Authenticate: Basic realm="Admin"');
    header('HTTP/1.0 401 Unauthorized');
    die('Login required'); // string[13]
}
echo "Welcome admin";
?>
