<?php
// $_GET ambil ?param=value dari URL (?name=John).
// Output: "Name: John" jika URL test.php?name=John - string[4] dari $_GET[string[4]].
// Digunakan search/filter/pagination di e-commerce web.


// GET itu read-only (tidak mengubah isi server).

$name = $_GET['name'] ?? 'Guest'; // string[?] dari URL atau string[5] default
echo "Name: " . htmlspecialchars($name); // escape XSS
?>

<!-- Analogi gampang:
Bayangkan kamu pesan bakso.
Urutan asli:

Kamu pesan
Abang masak
Bakso datang

Tapi orang bilang:
“bakso diambil dari abang”
Padahal kamu PESAN dulu  -->




<!-- ini penjelasan terbaru get dan post itu sama bedanya cuman cara kerjanya , kalau get keliatan di url kalau post gak  -->
<!-- 

// $_GET:
// - Data dikirim via URL (visible: ?nama=value)
// - Cocok untuk: search, filter, pagination
// - Bisa di-bookmark & di-cache browser
// - Ukuran terbatas (~2KB)
// - TIDAK AMAN untuk data sensitif (password)
-->
