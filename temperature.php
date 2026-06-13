<?php

function celsiusToFahrenheit($celsius) {

    return ($celsius * 9/5) + 32;
}

function fahrenheitToCelsius($fahrenheit) {

    return ($fahrenheit - 32) * 5/9;
}

$celsius = 25;
$fahrenheit = 77;

echo "25 Celsius = " . celsiusToFahrenheit($celsius) . " Fahrenheit<br>";

echo "77 Fahrenheit = " . fahrenheitToCelsius($fahrenheit) . " Celsius";

?>