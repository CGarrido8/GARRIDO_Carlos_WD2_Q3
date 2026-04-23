<?php
// function to print numbers with some conditions
function yesNoMaybe($n) {

    // loop from 1 to n
    for ($i = 1; $i <= $n; $i++) {

        // if divisible by both 3 and 8
        if ($i % 3 == 0 && $i % 8 == 0) {
            echo "Maybe<br>";

        // if divisible by 3 only
        } elseif ($i % 3 == 0) {
            echo "Male<br>";

        // if divisible by 8 only
        } elseif ($i % 8 == 0) {
            echo "No<br>";

        // if none of the conditions
        } else {
            echo $i . "<br>";
        }
    }
}

// just testing
yesNoMaybe(24);
?>