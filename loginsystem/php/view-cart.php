<!-- view-cart.php  -->
<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);


// Check if $_SESSION['cart'] is set and not empty
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    // Check if the first element of $_SESSION['cart'] is set and has an 'id' key
    if (isset($_SESSION['cart'][0]['id'])) {
        // Access the 'id' key of the first element of $_SESSION['cart']
        $sessionServiceId = $_SESSION['cart'][0]['id'];
    }
}




// Function to check if an array is unique
function isUniqueArray($array) {
    return count($array) === count(array_unique($array, SORT_REGULAR));
}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Cart</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.3/jspdf.umd.min.js"></script>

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

    .checkout-btn,
    .remove-btn {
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

    .back-to-services-btn:hover,
    .checkout-btn:hover,
    .remove-btn:hover {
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
    .checkout-btn,
    .remove-btn {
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
        <?php
        // Include your database connection file
        include_once("../includes/config.php");
        // $serviceId = $_SESSION['cart'][0]['id'];

        $total_amount = 0; // Initialize total amount

        foreach ($_SESSION['cart'] as $service) {
            // Fetch details of the selected service
            $serviceId = $service['id'];
            $query = "SELECT id, service_name, service_description, service_price, service_image FROM services WHERE id = '$serviceId'";
            $result = mysqli_query($con, $query);
        
            if ($result && $row = mysqli_fetch_assoc($result)) {
                echo '<div class="service-item" data-service-id="' . $serviceId . '">';
                echo '<img src="../admin/' . $row['service_image'] . '" alt="' . $row['service_name'] . ' Image" class="service-image">';
                echo '<p>Service in Cart:</p>';
                echo '<p>' . $row['service_name'] . ' - ₹' . $row['service_price'] . '</p>';
                echo '<p>' . $row['service_description'] . '</p>';
                echo '<button class="remove-service-btn" style="background-color: #ff0000; color: #fff; border: none; padding: 5px 10px; border-radius: 5px;" onclick="removeService(' . $serviceId . ')">-</button>';
                echo '</div>';
        
                // Add service price to total amount
                $total_amount += $row['service_price'];
            }
        }
        
        echo '<input type="hidden" id="totalAmount" value="' . $total_amount . '">';



        // Close the database connection
        mysqli_close($con);
        ?>
        </div>
        <div id="displayTotalAmount">Total Amount: ₹<?php echo $total_amount; ?></div>
        <a href="services.php" class="back-to-services-btn">Back to Services</a>
        <?php if (!empty($_SESSION['cart'])) : ?>
        <a href="javascript:void(0)" class="checkout-btn" 
           data-productids="<?php echo json_encode($_SESSION['cart']); ?>">Checkout</a>
    <?php endif; ?>

    </main>


    <footer>
        <p>&copy; 2024 View Cart</p>
    </footer>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


<script>
// Event delegation to handle clicks on remove service buttons
document.getElementById('cart').addEventListener('click', function(event) {
    // Check if the clicked element is a remove service button
    if (event.target.classList.contains('remove-service-btn')) {
        // Get the service ID from the data-service-id attribute of the clicked button
        var serviceId = event.target.getAttribute('data-service-id');

        // Call the removeService function with the serviceId
        removeService(serviceId);
    }
});
function removeService(serviceId) {
    console.log("Removing service with ID: " + serviceId);

    // Send an AJAX request to a PHP script to remove the service from the cart
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
        if (xhr.readyState === XMLHttpRequest.DONE) {
            if (xhr.status === 200) {
                // Remove the service item from the cart interface
                var serviceItem = document.querySelector('.service-item[data-service-id="' + serviceId + '"]');
                if (serviceItem) {
                    // Find the paragraph element containing the price
                    var priceElement = serviceItem.querySelector('p');
                    if (priceElement) {
                        // Extract the price from the text content
                        var priceText = priceElement.innerText;
                        var priceMatch = priceText.match(/₹(\d+(\.\d{1,2})?)/);
                        if (priceMatch) {
                            // Parse the price of the removed service
                            var removedPrice = parseFloat(priceMatch[1]);
                            if (!isNaN(removedPrice)) {
                                // Update the total amount
                                var totalElement = document.getElementById('totalAmount');
                                if (totalElement) {
                                    var totalAmount = parseFloat(totalElement.value);
                                    if (!isNaN(totalAmount)) {
                                        totalAmount -= removedPrice;
                                        totalElement.value = totalAmount.toFixed(2);
                                        document.getElementById('displayTotalAmount').innerText = 'Total Amount: ₹' + totalAmount.toFixed(2);
                                    } else {
                                        console.error('Invalid total amount');
                                    }
                                } else {
                                    console.error('Total amount element not found');
                                }
                            } else {
                                console.error('Invalid removed price');
                            }
                        } else {
                            console.error('Price not found or invalid format');
                        }
                    } else {
                        console.error('Price element not found');
                    }
                    // Remove the service item from the DOM
                    serviceItem.remove();
                } else {
                    console.error('Service item not found');
                }
            } else {
                // Handle error
                console.error('Error removing service');
            }
        }
    };
    xhr.open('POST', 'remove-service.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.send('service_id=' + encodeURIComponent(serviceId));
}

</script>





<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
$(document).ready(function(){
    $(".checkout-btn").on("click", function(e){
        console.log("Checkout button clicked");

        // Confirm dialog
        if (confirm("Are you sure you want to proceed to pay?")) {
            let cartItems = <?php echo json_encode($_SESSION['cart']); ?>;
            let totalAmount = 0; // Variable to track the total amount for all items

            console.log("Cart Items:", cartItems); // Log cartItems to console
            if (Array.isArray(cartItems)) {
                cartItems.forEach(function(item) {
                    let amount = parseInt(item.price) * 100; // Convert price to paise
                    totalAmount += amount; // Accumulate item prices
                });

                // Proceed with the payment
                // Here you can put the logic for payment processing

                let options = {
                    "key": "rzp_test_3i3o5utJPrMr8z",
                    "amount": totalAmount,
                    "name": "Car-Mechanic",
                    "description": "Total Payment",
                    "image": "../images/car-mechanic.png",
                    "handler": function (response) {
                        console.log("Razorpay handler called");
                        let paymentid = response.razorpay_payment_id;

                        // Send the payment details to the backend
                        $.ajax({
                            url: "payment-process.php",
                            type: "POST",
                            data: {
                                product_id: cartItems.map(item => item.id).join(','),
                                payment_id: paymentid,
                                service_name: cartItems.map(item => item.name).join(','),
                                service_price: totalAmount / 100 // Convert back to rupees
                            },
                            success: function(finalresponse) {
                                console.log("Response from payment-process.php:", finalresponse);
                                if (finalresponse.trim() === 'done') {
                                    console.log("Payment successful.");
                                    // Redirect to success page
                                    window.location.replace("http://localhost/dashboard/car-mechanic/loginsystem/php/success.php");
                                } else {
                                    console.log("Payment not successful. Response:", finalresponse);
                                }
                            },
                            error: function(xhr, status, error) {
                                console.log("Error:", error);
                            }
                        });
                    },
                    "theme": {
                        "color": "#FF0000"
                    }
                };

                // Create Razorpay instance and open the modal
                let rzp1 = new Razorpay(options);
                rzp1.open();

                // Prevent the default form submission
                e.preventDefault();
            } else {
                console.error("cartItems is not an array:", cartItems);
            }
        }
    });
});


</script>
</body>
</html>
