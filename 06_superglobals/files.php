<?php
// $_FILES dari <input type="file"> - array kompleks.
// Output: array(5) {name=>string[9], type=>string[15], size=>int[7], ...}
// Digunakan upload CV/foto di job portal atau CMS.
if (isset($_FILES['resume'])) { // array[5] struktur files
    print_r($_FILES['resume']); // debug file info
}
?>
