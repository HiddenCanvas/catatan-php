if (!kondisi) {
    // jalan kalau kondisi = false
}

if (kondisi) {
    // jalan kalau kondisi = true
}

if (kondisi) {
    // jalan kalau kondisi = true
} else {
    // jalan kalau kondisi = false
}

if (kondisi) {
    // jalan kalau kondisi = true
} elseif (kondisi_lain) {
    // jalan kalau kondisi_lain = true
} else {
    // jalan kalau kedua kondisi = false
}

switch (variabel) {
    case nilai1:
        // jalan kalau variabel = nilai1
        break;
    case nilai2:
        // jalan kalau variabel = nilai2
        break;
    default:
        // jalan kalau variabel bukan nilai1 dan bukan nilai2
        break;
}




// ternary operator atau if else tapi lebih ringkas 
// rumusnya
// (kondisi ? nilai_jika_benar : nilai_jika_salah);

// ini contohnya

echo "namaku "  . ($nama == "adek ilham " ? "yang ngetik ini bukan habib" : "habib") . "<br>"; 

$hasil = (kondisi) ? nilai_true : nilai_false;
