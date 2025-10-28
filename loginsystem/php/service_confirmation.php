<?php
// service_confirmation.php

session_start();

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $serviceId = $_GET['id'];

    // Include your database connection file
    include_once("../includes/config.php");

    // Fetch details of the selected service
    $query = "SELECT id, service_name, service_price FROM services WHERE id = $serviceId";
    $result = mysqli_query($con, $query);

    if ($result && $row = mysqli_fetch_assoc($result)) {
        $serviceName = $row['service_name'];
        $servicePrice = $row['service_price'];

        // Check if 'cart' session variable exists
        if (!isset($_SESSION['cart'])) {
            // If not, initialize an empty array
            $_SESSION['cart'] = array();
        }

        // Add the selected service to the cart
        $cartItem = array(
            'id' => $serviceId,
            'name' => $serviceName,
            'price' => $servicePrice
        );

        array_push($_SESSION['cart'], $cartItem);

        // Store the serviceId in the session for later retrieval
        $_SESSION['selected_service_id'] = $serviceId;

        // Redirect to cart page
        header("Location: view-cart.php");
        exit();
    } else {
        echo "Error: Service not found!";
    }

    // Close the database connection
    mysqli_close($con);
} else {
    echo "Error: Invalid service ID!";
}
?>
