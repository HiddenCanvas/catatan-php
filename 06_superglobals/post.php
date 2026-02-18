!



<?php
// $_POST dari <form method="POST"> - lebih aman dari GET.
// Output: "Email: user@test.com" - string[15] dari form input.
// Wajib untuk login/register form di banking/CRM system.
$email = $_POST['email'] ?? ''; // string[0-255] typical email length
echo "Email: " . htmlspecialchars($email);
?>

<!-- // $_POST:
// - Data tersembunyi di HTTP request body
// - Cocok untuk: login, upload file, form edit
// - Lebih aman (tidak tampil di URL)
// - Ukuran data tidak terbatas
// - Tidak bisa di-bookmark/cache -->




<!-- kegunaan post itu [MENAMBAH/MENGUBAH]  menambah komentar , regisyter user , edit data produk dll-->