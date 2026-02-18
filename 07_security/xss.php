<?php
// XSS prevention - escape output KESELURUHAN.
// Output: <script>alert('hack')</script> → &lt;script&gt;alert(&#039;hack&#039;)&lt;/script&gt;
// CRITICAL untuk user content (comment, forum, chat).
$evil = '<script>alert("XSS")</script>'; // string[25] malicious
$safe = htmlspecialchars($evil, ENT_QUOTES, 'UTF-8'); // string[65] escaped
echo $safe; // aman ditampilkan di HTML

// array[2] = array dengan 2 elements

// string[5] = string panjang 5 karakter

// int[3] = integer (3 digit)

// bool[1] = true/false

// 0 = index pertama array

// [1] = element kedua di array (count dari 0)



?>
