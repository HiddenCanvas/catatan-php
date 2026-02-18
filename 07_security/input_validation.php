<?php
// Validasi cegah SQLi/XSS/CSRF pada semua input.
// Output: "Valid" atau "Invalid" - bool[1] result.
// Wajib 100% form di production untuk OWASP Top 10 compliance.


// contoh 1
$name = $_POST['nama'] ?? ''; // string[0-50] raw input

$email = $_POST['email'] ?? ''; // string[0-320] raw input
if (filter_var($email, FILTER_VALIDATE_EMAIL)) { // bool[1] return
    echo "Valid email"; // processed
} else {
    echo "Invalid"; // reject
}
?>

<!-- contoh 2 -->
<!-- // Input validation penting untuk keamanan web application.
// Cegah serangan umum: SQL Injection, XSS, CSRF.
// Gunakan filter_var() dan berbagai macam filter lainnya, preg_match(), atau library validation.
<?php

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // 1️⃣ TAMPILKAN HALAMAN / FORM
    include 'form.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 2️⃣ PROSES DATA
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);

    if (!$name) {
        echo "Nama wajib diisi";
        exit;
    }

    echo "Halo, $name";
    exit;
}

// 3️⃣ METHOD LAIN (PUT, DELETE, dll)
http_response_code(405);
exit('Method not allowed');


// contoh 3

// Contoh lengkap validasi input form pendaftaran user. 

// 1️⃣ Hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

// 2️⃣ Ambil & filter input
$name  = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_NUMBER_INT);

$errors = [];

// 3️⃣ Validasi aturan bisnis
if (!$name || strlen($name) < 3) {
    $errors['name'] = 'Nama minimal 3 karakter';
}

if (!$email) {
    $errors['email'] = 'Email tidak valid';
}

if (!$phone || strlen($phone) < 10) {
    $errors['phone'] = 'Nomor HP tidak valid';
}

// 4️⃣ Jika gagal → stop
if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'status' => 'error',
        'errors' => $errors
    ]);
    exit;
}

// 5️⃣ Lolos validasi → proses (DB / Email / dll)
echo json_encode([
    'status' => 'success',
    'message' => 'Data valid dan siap diproses',
    'data' => [
        'name' => $name,
        'email' => $email,
        'phone' => $phone
    ]
]);
