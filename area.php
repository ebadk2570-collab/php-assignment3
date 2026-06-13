<?php

function rectangleArea($length, $width) {

    return $length * $width;
}

function triangleArea($base, $height) {

    return 0.5 * $base * $height;
}

function circleArea($radius) {

    return 3.14159 * $radius * $radius;
}

echo "Rectangle Area: " . rectangleArea(10, 5) . "<br>";

echo "Triangle Area: " . triangleArea(8, 6) . "<br>";

echo "Circle Area: " . circleArea(7);

?>