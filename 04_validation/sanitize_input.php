<?php
// sanitize_input.php

$input = "<script>alert('XSS')</script>";

$clean = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');

echo $clean;
// htmlspecialchars → mengubah karakter khusus menjadi entitas HTML
// ENT_QUOTES → mengubah tanda kutip tunggal dan ganda menjadi entitas HTML
// 'UTF-8' → memastikan encoding yang digunakan adalah UTF-8
