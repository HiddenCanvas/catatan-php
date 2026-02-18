<?php

// explode_implode.php

$string = "PHP,JavaScript,Python";

$array = explode(",", $string);
print_r($array);

$newString = implode(" | ", $array);
echo $newString;

// explode → string jadi array

// implode → array jadi string