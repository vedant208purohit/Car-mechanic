<?php
session_start();

// Check if service ID is received and is not empty
if (isset($_POST['service_id']) && !empty($_POST['service_id'])) {
    $serviceId = $_POST['service_id'];

    // Loop through the cart to find and remove the service with the given ID
    foreach ($_SESSION['cart'] as $key => $service) {
        if ($service['id'] == $serviceId) {
            // Remove the service from the cart
            unset($_SESSION['cart'][$key]);
            
            // Recalculate the total amount
            $totalAmount = 0;
            foreach ($_SESSION['cart'] as $service) {
                $totalAmount += $service['price'];
            }
            
            // Send the updated total amount as a response
            echo $totalAmount;
            
            break; // Stop looping once the service is found and removed
        }
    }

} else {
    // Send a response indicating failure
    echo 'Failed to remove service from cart.';
}
?>
