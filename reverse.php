<?php

function reverseString($str) {

    return strrev($str);
}

$original = "Hello World";

$reversed = reverseString($original);

echo "Original String: " . $original . "<br>";

echo "Reversed String: " . $reversed;

?>