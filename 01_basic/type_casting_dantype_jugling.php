<?php 

(int)
(string)
(bool)
(float)
(array)

// contoh type casting
$number = 10.5;
$integerNumber = (int) $number; // hasil: 10
$stringNumber = (string) $number; // hasil: "10.5"
$booleanValue = (bool) $number; // hasil: true, karena 10.5 dianggap sebagai nilai yang benar
$arrayValue = (array) $number; // hasil: [10.5], karena tipe array akan mengubah nilai menjadi elemen dalam array


//  type jugling adalah Proses otomatis PHP mengubah tipe data secara implisit saat operasi dilakukan.
// flow atau alur kerjanya 

// 1. Apakah operand string?
// 2. Apakah string berisi angka?
// 3. Jika ya → konversi ke numeric
// 4. Lakukan operasi


// contoh type juggling

$result = "5" + 10; // hasil: 15, karena string "5" akan otomatis dikonversi menjadi integer 5


// bahaya dari type jugling
var_dump(0 == "0");        // true
var_dump(0 == "");         // true
var_dump(0 == null);       // true
var_dump("123abc" == 123); // true
var_dump("abc" == 0);     // true, karena string non-numeric dianggap sebagai 0

// untuk menghindari masalah ini, gunakan operator identitas (===) yang memeriksa tipe data juga
var_dump(0 === "0");       // false
var_dump(0 === "");        // false
var_dump(0 === null);      // false
var_dump("123abc" === 123); // false



// contoh real case type juggling
// Mengambil data dari form, jika tidak ada maka gunakan nilai default
$formData = ["age" => "25"];
$age = $formData["age"] ?? 18; // hasil: "25", karena nilai dari formData adalah string, meskipun kita mengharapkan angka
echo "Umur: $age\n"; // Output: Umur: 25

// untuk menghindari masalah ini, kita bisa melakukan type casting secara eksplisit
$formData = ["age" => "25"];
$age = isset($formData["age"]) ? (int) $formData["age"] : 18; // hasil: 25, karena kita melakukan type casting ke integer
echo "Umur: $age\n"; // Output: Umur: 25

// contoh lain yang lebih berbahaya  dan alasna kenap harus pakai === dan bukan  ==

$passwordFromDB = "0e123456";
$userInput = "0e987654";

if ($passwordFromDB == $userInput) {
    echo "Login sukses";
}