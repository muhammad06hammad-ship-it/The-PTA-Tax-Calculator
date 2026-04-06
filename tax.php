<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Variables
$phoneModel = "iPhone 14";
$basePrice = 200000;
$isImported = true;

// Tax calculation
if ($isImported) {
    $tax = $basePrice * 0.20;
} else {
    $tax = 0;
}

// Final price
$finalPrice = $basePrice + $tax;

// Output
echo "<h1>The final price for the $phoneModel is Rs. $finalPrice</h1>";

?>