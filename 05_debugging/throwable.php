<?php

//throwable adalah interface yang digunakan untuk menangani error dan exception d

// Throwable memiliki dua implementasi utama: Error dan Exception
// Error digunakan untuk menangani kesalahan yang terjadi pada level bahasa, seperti syntax error atau fatal error
// Exception digunakan untuk menangani kesalahan yang terjadi pada level aplikasi, seperti kesalahan logika / bisinis


// properti dan method pada Throwable
$e->getMessage();           // Mengambil pesan error utama yang dikirim saat throw.
$e->getCode();              // Mengambil kode error yang dikirim saat throw.    
$e->getFile();              // Mengambil nama file tempat error terjadi.
$e->getLine();              // Mengambil nomor baris tempat error terjadi.  
$e->getTrace();             // Mengambil stack trace error dalam bentuk array.  
$e->getTraceAsString();     // Mengambil stack trace error dalam bentuk string.


////////////////////////////////////////////////////////////////////////////

declare(strict_types=1);

/*
=========================================================
TUTORIAL THROWABLE + HTTP ERROR CODE + ALUR EKSEKUSI
=========================================================

Konsep Besar:

Throwable
 ├── Exception  → Kesalahan logika (bisa dikontrol)
 └── Error      → Kesalahan sistem / bug

Dalam Web Development, Exception sering dikaitkan
dengan HTTP Status Code.

=========================================================
APA ITU HTTP STATUS CODE?
=========================================================

200 → OK (berhasil)
400 → Bad Request (input salah)
401 → Unauthorized (belum login)
403 → Forbidden (tidak punya akses)
404 → Not Found (data tidak ditemukan)
422 → Unprocessable Entity (validasi gagal)
500 → Internal Server Error (error sistem)

=========================================================
*/


/*
=========================================================
CONTOH 1 — 400 BAD REQUEST
=========================================================
*/

function prosesUmur(int $umur): string
{
    if ($umur < 0) {
        // 400 artinya client kirim data salah
        throw new Exception("Umur tidak boleh negatif", 400);
    }

    return "Umur valid";
}


/*
=========================================================
CONTOH 2 — 401 UNAUTHORIZED
=========================================================
*/

function cekLogin(bool $sudahLogin): string
{
    if (!$sudahLogin) {
        throw new Exception("Silakan login terlebih dahulu", 401);
    }

    return "Akses diberikan";
}


/*
=========================================================
CONTOH 3 — 403 FORBIDDEN
=========================================================
*/

function cekRole(string $role): string
{
    if ($role !== "admin") {
        throw new Exception("Anda tidak memiliki akses admin", 403);
    }

    return "Selamat datang admin";
}


/*
=========================================================
CONTOH 4 — 404 NOT FOUND
=========================================================
*/

function cariUser(int $id): string
{
    if ($id !== 1) {
        throw new Exception("User tidak ditemukan", 404);
    }

    return "User ditemukan";
}


/*
=========================================================
CONTOH 5 — 422 VALIDATION ERROR
=========================================================
*/

function validasiEmail(string $email): string
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Format email tidak valid", 422);
    }

    return "Email valid";
}


/*
=========================================================
CONTOH 6 — ERROR SISTEM (500)
=========================================================
*/

function bagi(int $a, int $b): float
{
    if ($b === 0) {
        throw new Exception("Tidak bisa dibagi nol", 500);
    }

    return $a / $b;
}



/*
=========================================================
SIMULASI ALUR APLIKASI WEB
=========================================================

ALUR NORMAL WEB:

1. User kirim request
2. Sistem validasi
3. Sistem cek login
4. Sistem cek role
5. Sistem ambil data
6. Sistem kirim response

Kalau ada masalah → throw Exception
Lalu ditangkap oleh catch(Throwable)
=========================================================
*/

try {

    echo "<h3>Simulasi Web Flow</h3>";

    // Ganti-ganti ini untuk test skenario
    prosesUmur(-5);
    cekLogin(true);
    cekRole("user");
    cariUser(2);
    validasiEmail("email_salah");
    bagi(10, 0);

    echo "Semua proses berhasil!";

} catch (Throwable $e) {

    /*
    =====================================================
    ALUR SAAT ERROR TERJADI
    =====================================================

    1. throw dipanggil
    2. Eksekusi berhenti
    3. Lompat ke catch
    4. Kita baca detail error
    5. Kirim HTTP response sesuai code
    =====================================================
    */

    $code = $e->getCode();
    $message = $e->getMessage();

    // Jika tidak ada code, default 500
    if ($code === 0) {
        $code = 500;
    }

    http_response_code($code);

    echo "<h2>Terjadi Error</h2>";
    echo "<b>HTTP Code:</b> $code <br>";
    echo "<b>Pesan:</b> $message <br>";

    echo "<hr>";
    echo "<b>File:</b> " . $e->getFile() . "<br>";
    echo "<b>Line:</b> " . $e->getLine() . "<br>";

    echo "<hr>";
    echo "<b>Trace:</b><br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";

    /*
    =====================================================
    DI PRODUCTION:
    =====================================================

    - Jangan tampilkan file & line
    - Simpan ke log
    - Tampilkan pesan umum saja

    error_log($e);
    echo "Internal Server Error";
    =====================================================
    */
}


/*
=========================================================
RANGKUMAN ALUR THROWABLE
=========================================================

Contoh kasus:

User kirim email salah

↓
validasiEmail() jalan

↓
throw new Exception("Format email tidak valid", 422);

↓
Eksekusi berhenti

↓
Masuk ke catch(Throwable $e)

↓
Ambil:
$e->getMessage()
$e->getCode()
$e->getFile()
$e->getLine()
$e->getTraceAsString()

↓
Kirim HTTP Response sesuai code

=========================================================


INGAT MUDAHNYA:

400 → Data yang dikirim salah
401 → Belum login
403 → Tidak punya izin
404 → Data tidak ada
422 → Validasi gagal
500 → Error sistem

=========================================================
SELESAI
=========================================================
*/
