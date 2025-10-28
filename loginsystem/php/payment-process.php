<?php 
error_reporting(E_ALL);
ini_set('display_errors', 'On');
session_start();
include_once("../includes/config.php");

// Check if all necessary fields are present in the POST data
if(isset($_POST['payment_id'], $_POST['product_id'], $_POST['service_name'], $_POST['service_price'])) {
    // Assign form data to variables
    $paymentid = $_POST['payment_id'];
    $productid = $_POST['product_id'];
    $serviceName = $_POST['service_name'];
    $servicePrice = (int)$_POST['service_price'];
    $dt = date('Y-m-d H:i:s'); // Use 'H' for 24-hour format

    // Retrieve user_id from session
    $userId = $_SESSION['user_id'];

    // Prepare the SQL statement
    $stmt = $con->prepare("INSERT INTO payment (user_id, product_id, service_name, service_price, payment_id, added_date) VALUES (?, ?, ?, ?, ?, ?)");

    // Bind parameters
    $stmt->bind_param("iisiss", $userId, $productid, $serviceName, $servicePrice, $paymentid, $dt);

    // Execute the statement
    $result = $stmt->execute();

    if ($result) {
        // Output success message
        echo 'done';
    } else {
        // If there was an error, output the SQL query and the error message
        echo "Error executing query:<br>";
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}
?>
