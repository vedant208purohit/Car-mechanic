<?php
session_start();

// Calculate the total amount
$totalAmount = 0;
foreach ($_SESSION['cart'] as $service) {
    $totalAmount += $service['price'];
}

// Send the total amount as the response
echo $totalAmount;
?>
