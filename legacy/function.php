<?php

function printNumbers($start, $end) {
    for ($i = $start; $i <= $end; $i++) {
        echo "Number: $i<br>";
    }
}

printNumbers(1, 5);
?>
