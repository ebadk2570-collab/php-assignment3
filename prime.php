<?php

function isPrime($num) {

    if ($num <= 1) {
        return "$num is not a Prime Number";
    }

    for ($i = 2; $i < $num; $i++) {

        if ($num % $i == 0) {
            return "$num is not a Prime Number";
        }
    }

    return "$num is a Prime Number";
}

$number = 7;

echo isPrime($number);

?>