<?php

// A. Untuk membuat tipe data agar bisa  null 

// biasanya kalau pakai kode sperti ini maka bakal eror sebaba wajib me return string
function getNama(): string {
    return "Cuy";
}

// untuk mengatasi masalah ini kita bisa menggunakan nullable type dengan menambahkan tanda tanya (?) sebelum tipe data
function getNamas(): ?string {
    return null;
}

// contoh lain
function findUser($id): ?string {
    if ($id == 1) {
        return "Cuy";
    }
    return null;
}




// // B. Nullsafe Operator ( ?-> )
// // nullsafe operator ( ?-> ) adalah operator yang digunakan untuk mengakses properti atau metode dari sebuah objek yang mungkin null tanpa menyebabkan error.
// // contoh penggunaan nullsafe operator


// // kalau pakai kode baisnaya yaitu $user = null;
// $nama = null;
// $user = null ;
// echo $user->nama;
// // maka akan terjadi error "Trying to access property on null"

// $user = null;
// echo $user?->nama;
// // outputnay null 


// class User {
//     public $name = "Cuy";
// }

// $user = new User();
// echo $user?->name;
// // outputnya Cuy

// $user = null;
// echo $user?->name;
// // outputnya null, karena kita menggunakan nullsafe operator, jadi ketika $user null maka

// // Contoh lebih dalam 
// echo $user?->profile?->email;
// //Artinya:
// // Kalau user ada
// // DAN profile ada
// // Ambil email
// // Kalau salah satu null → berhenti tanpa error