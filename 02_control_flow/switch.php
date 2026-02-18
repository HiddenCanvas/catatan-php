<?php
$role = "admin";

switch ($role) {
    case "admin":
        echo "Dashboard admin";
        break;
    case "user":
        echo "Dashboard user";
        break;
    default:
        echo "Role tidak dikenal";
}
// switch case harus diakhiri dengan break agar tidak lanjut ke case berikutnya