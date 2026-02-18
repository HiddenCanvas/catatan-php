<?php
/*
=========================================================
$_FILES
=========================================================

Digunakan untuk upload file.
*/

echo "<h2>Contoh Upload File</h2>";
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="fileUpload">
    <button type="submit">Upload</button>
</form>

<?php

if (isset($_FILES['fileUpload'])) {

    echo "Nama file: " . $_FILES['fileUpload']['name'] . "<br>";
    echo "Ukuran: " . $_FILES['fileUpload']['size'] . " bytes<br>";
    echo "Temporary path: " . $_FILES['fileUpload']['tmp_name'] . "<br>";

    // Contoh pindahkan file
    // move_uploaded_file($_FILES['fileUpload']['tmp_name'], "uploads/" . $_FILES['fileUpload']['name']);
}

/*
Syntax Penting:
$_FILES['file']['name']
$_FILES['file']['size']
$_FILES['file']['tmp_name']
move_uploaded_file()
*/
