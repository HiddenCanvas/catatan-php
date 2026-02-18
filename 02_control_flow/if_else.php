<?php

$var = 101;

if ($var < 30) {
    echo "var lebih kecil  dari 30";
    return ; // sebenarnya gak perlu return pun bisa kalau gak di dalam function dan cumann echo ,  guard clause, menghentikan eksekusi selanjutnya
}
else if ($var  > 50) {
    echo "var lebih besar dari 50 " ;
    }
else {
    echo " var lebih besar dari 30 dan lebih kecil dari 50 ";
}

// if bisa dipakai di luar function
// return tidak boleh di luar function

