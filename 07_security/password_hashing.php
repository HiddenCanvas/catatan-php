<?php
// password_hash() bcrypt default - NEVER pakai md5/sha1.
// Output: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi - string[60]
// Digunakan register/login di semua web app modern.
$password = 'secret123'; // string[9] plaintext
$hash = password_hash($password, PASSWORD_DEFAULT); // string[60] hashed
// Verify: password_verify('secret123', $hash) return bool[1] true
echo $hash;
?>
