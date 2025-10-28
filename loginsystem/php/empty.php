<!-- empty.php  -->
<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);


// Unset the session variable storing the selected service ID
unset($_SESSION['selected_service_id']);

// Redirect back to the view-cart.php page
// header("Location: view-cart.php");
// exit();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Cart</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        header {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 1em;
        }

        main {
            max-width: 800px;
            margin: 20px auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .back-to-services-btn {
            text-align: center;
        }

        .checkout-btn {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: red;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
        }

        .back-to-services-btn:hover {
            background-color: #555;
        }

        .checkout-btn:hover {
            background-color: #555;
        }

        .cart-items {
            text-align: center;
        }

        .cart-items p {
            color: #333;
        }

        .service-image {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .back-to-services-btn,
        .checkout-btn {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        footer {
            text-align: center;
            padding: 1em;
            background-color: #333;
            color: white;
        }
    </style>
</head>
<body>
    <header>
        <h1>View Cart</h1>
        <a href="index.php" style="color:white;text-decoration:none;margin-right:200px;">Home</a>
        <a href="search.php" style="color:white;text-decoration:none;">Search</a>
    </header>

    <main>
        <div class="cart-items">
            <p>No service found in cart</p>
        </div>

        <a href="services.php" class="back-to-services-btn">Back to Services</a>
    </main>

    <footer>
        <p>&copy; 2024 View Cart</p>
    </footer>
</body>
</html>
