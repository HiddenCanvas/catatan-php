<?php


/**
 * 📚 CHEAT SHEET: MANIPULASI ARRAY PHP (Dunia Kerja Version)
 * ---------------------------------------------------------
 * Catatan ini dirancang untuk referensi cepat saat koding.
 * Ingat: Di backend, data adalah Array. Kuasai Array = Kuasai Backend.
 */

// =============================================================================
// 1. KELOMPOK DASAR: MUTASI (Mengubah variabel asli)
// =============================================================================

// --- array_push() ---
// Kegunaan: Menambah satu atau lebih elemen ke akhir array.
// Real-world: Menambahkan item baru ke dalam keranjang belanja.
$cart = ["Laptop", "Mouse"];
array_push($cart, "Keyboard", "Monitor"); 
// Tip: Jika cuma tambah 1 item, lebih cepat pakai: $cart[] = "Webcam";

// --- array_pop() ---
// Kegunaan: Menghapus item TERAKHIR dari array.
// Real-world: Fitur "Undo" atau mengambil antrean paling belakang.
array_pop($cart); // "Monitor" terhapus

// --- array_splice() ---
// Kegunaan: Operasi "Bedah". Bisa hapus, ganti, atau sisipkan di posisi MANAPUN.
// Rumus: array_splice(array, start, delete_count, replacement)
$numbers = [1, 2, 3, 4, 5];
array_splice($numbers, 2, 1, [99]); 
// Artinya: Pergi ke index 2, hapus 1 elemen (angka 3), ganti dengan 99.
// Hasil: [1, 2, 99, 4, 5]


// =============================================================================
// 2. KELOMPOK UTILITAS: STRUKTUR & INFORMASI
// =============================================================================

// --- array_slice() ---
// Kegunaan: Mengambil potongan array TANPA mengubah variabel aslinya.
// Real-world: Pagination (Misal: ambil data produk urutan 11 sampai 20).
$data = ["A", "B", "C", "D", "E"];
$subset = array_slice($data, 1, 3); // Ambil index 1 sebanyak 3 elemen.
// Hasil $subset: ["B", "C", "D"] | $data tetap utuh.

// --- array_keys() ---
// Kegunaan: Mengambil semua "Key" atau nama index dari array asosiatif.
$user = ["id" => 1, "name" => "Budi", "role" => "Admin"];
$fields = array_keys($user); 
// Hasil: ["id", "name", "role"]

// --- array_merge() ---
// Kegunaan: Menggabungkan dua atau lebih array menjadi satu.
// Real-world: Menggabungkan data settingan default dengan settingan user.
$default = ["theme" => "light", "notif" => true];
$custom  = ["theme" => "dark"];
$config  = array_merge($default, $custom); 
// Hasil: ["theme" => "dark", "notif" => true] (Key yang sama akan ditimpa yang baru)


// =============================================================================
// 3. KELOMPOK ADVANCED: FUNCTIONAL PROGRAMMING
// (Sangat sering dipakai di Laravel atau Project Modern)
// =============================================================================



// --- array_filter() ---
// Kegunaan: Menyaring data berdasarkan kondisi tertentu.
// Real-world: Mencari user yang statusnya "active" saja.
$ages = [15, 20, 18, 25, 30];
$adults = array_filter($ages, function($age) {
    return $age >= 18; 
});
// Tip: Index asli tetap terjaga. Pakai array_values() jika ingin reset index ke 0.

// --- array_map() ---
// Kegunaan: Memodifikasi SETIAP elemen dalam array.
// Real-world: Mengubah semua harga di database (ditambah PPN 10%).
$prices = [1000, 2000, 3000];
$taxedPrices = array_map(function($price) {
    return $price * 1.1;
}, $prices);

// --- KOMBINASI (PRO LEVEL) ---
// Contoh: Ambil angka genap, lalu kuadratkan hasilnya.
$numbers = [1, 2, 3, 4, 5, 6];
$result = array_map(
    fn($n) => $n * $n, // Arrow Function (PHP 7.4+)
    array_filter($numbers, fn($n) => $n % 2 == 0)
);
// Hasil: [4, 16, 36]


// =============================================================================
// 4. TIPS DUNIA KERJA
// =============================================================================
// 1. Selalu gunakan sintaks pendek [] daripada array().
// 2. Gunakan isset($arr['key']) atau ?? (null coalescing) sebelum akses data.
// 3. Jangan pakai count() di dalam loop for, simpan di variabel dulu.
// 4. array_column() sangat berguna untuk ambil 1 kolom saja dari hasil database.

echo "File catatan array berhasil dimuat!";












////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


// fungsi bawaan PHP untuk mengolah array

// array_map()     // menerapkan fungsi ke setiap elemen array
// array_filter()  // menyaring elemen array berdasarkan kondisi tertentu
// array_push()    // menambah elemen di akhir array
// array_merge()   // menggabungkan 2 array atau lebih jadi 1 array
// array_pop()     // menghapus index terakhir
// array_spilce()   // menghapus atau menyisipkan elemen di posisi tertentu
// array_slice()   // ngambil sebagian array namun gak mengubah array aslinya
// array_keys()    // ngasih tau key atau yang biasanya jadi index di array asosiatf ada  apa aja di array

// Di dunia kerja:
// 90% data backend = array
// (hasil DB, API, JSON)

/////////////////// contoh array_push()
$ages = [20, 30];
array_push($ages, 60, 70);
print_r($ages);
// output : $ages = [20, 30, 60, 70];   



/////////////////// contoh array_pop()
array_pop($ages); // menghapus index terakhir
print_r($ages);
// output : $ages = [20 , 30, 60];


$sliced = array_slice($ages, 1, 2); // mengambil (tanpa mengubah variabel aslinya) dari index 1 (bukan 0) sebanyak 2 elemen lalu dimasukkan ke variabel baru
print_r($sliced);
//output :
// output : $ages [20 , 30, 60]; $sliced = [30, 60];


/////////////////// contoh array_splice()
$arra = [ 1,2,3,4,5,6,7,8,9,10];
array_splice ($arra , 3 , 0 , [100,200,300]); 
// artinya itu hey  kamu pergi ke arra di index ke 3 , lalu hapus 0 elemen , lalu sisipkan elemen baru [100,200,300]
print_r($arra);
// output : $arra = [1,2,3,100,200,300,4,5,6,7,8,9,10];




/////////////////// contoh array_keys()
$person = [
    "name" => "Bobo",
    "age" => 10,
    "height" => 120.5,
];
$keys = array_keys($person);
print_r($keys);
// output : $keys = ["name", "age", "height"];



/////////////////// contoh array_merge()
$fruits1 = ["apple", "banana"];
$fruits2 = ["mango", "orange"];
$allFruits = array_merge($fruits1, $fruits2);
print_r($allFruits);
// output : $allFruits = ["apple", "banana", "mango", "orange"];




/////////////////// contoh array_filter()
$angka = [5, 12, 8, 20];

$hasil = array_filter($angka, function($n) {
    return $n > 10; // Cek: Apakah n lebih besar dari 10? 
});
// Hasil: [12, 20]
print_r($hasil);

// rumusnya :

// array_filetr (nama array , function($tiapelemen)) {kondisinya apa}
// output : $hasil = [12, 20];
// catatan: index-nya tetap mengikuti array asli



/////////////////// contoh array_map()   buat mengubah seluruh isi array 
$users = ["budi", "susi"];

$hasil = array_map(function($nama) {
    return strtoupper($nama); // Ubah jadi huruf besar
}, $users);
// Hasil: ["BUDI", "SUSI"]



$squaredNumbers = array_map(function($num) {
    return $num * $num;
}, $numbers);
print_r($squaredNumbers);
// output : $squaredNumbers = [1, 4, 9, 16, 25, 36, 49, 64, 81, 100];



/////////////////// contoh kombinasi array_map() dan array_filter()
$evenSquaredNumbers = array_map(function($num) {
    return $num * $num;
}, array_filter($numbers, function($num) {
    return $num % 2 == 0;
}));    