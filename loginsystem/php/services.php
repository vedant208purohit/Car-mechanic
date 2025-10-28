<!-- services.php  -->
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
// Include your database connection file
include_once("../includes/config.php");

// Fetch existing services
$query = "SELECT id, service_name, service_price, service_image FROM services";
$result = mysqli_query($con, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <title>Services</title>
  <style>
/* Global Styles */
<?php 
    include "style.css";
    ?>
.box {
  background-color: #fff;
  border-radius: 5px;
  padding: 20px;
  margin: 20px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  flex: 0 0 300px; /* Set fixed width for each box */
  display: flex; /* Add display flex to align items vertically */
  flex-direction: column; /* Align items vertically */
  align-items: center; /* Align items horizontally */
}

.box img {
  max-width: 100%;
  height: auto;
  border-radius: 5px;
  /* Set a fixed height for the images */
  height: 200px; /* Adjust the value as needed */
  margin-bottom: 15px; /* Add some space between the image and the button */
}

.box h3 {
  margin-top: 15px;
  margin-bottom: 10px;
  color: #333;
}

.price {
  font-size: 18px;
  font-weight: bold;
  color: #007bff;
}

.box button {
  background-color: #007bff;
  color: #fff;
  border: none;
  padding: 10px 20px;
  border-radius: 5px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.box button:hover {
  background-color: #0056b3;
}

  
  </style>
</head>

<body>
<header>
<h2><img src="../images/car-mechanic.png" height="85px" width="200px"></h2>
    <nav>
      <a href="index.php">HOME</a>
      <a href="services.php" class="active">SERVICES</a>
      <a href="contact.php">CONTACT</a>
      <a href="about.php">ABOUT</a>
      <a href="search.php"><i class="fa fa-search"></i></a>
      <a href="view-cart.php"> <i class="fa-solid fa-cart-shopping"></i></a>
    </nav>
    <?php
    if(isset($_SESSION['id']) && isset($_SESSION['name'])){
          echo "<div class='user'>$_SESSION[name] - <a href='logout.php'>LOGOUT</a></div>";
      }


        
    ?>
</header>

<!-- ... (existing code) ... -->

<div class="services">
    <h1>Our Services</h1>
    <div class="boxes" id="servicesContainer">
        <?php
        include_once("../includes/config.php");

        // Fetch details of all services
        $query = "SELECT id, service_name, service_price, service_image FROM services";
        $result = mysqli_query($con, $query);

        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $serviceId = $row['id'];
                $serviceName = $row['service_name'];
                $servicePrice = $row['service_price'];
                $serviceImage = $row['service_image'];

                echo '<div class="box style">';
                echo '<img src="../admin/' . $serviceImage . '" alt="' . $serviceName . ' Image">';
                echo '<h3>' . $serviceName . '</h3>';
                echo '<p style="text-align: center;font-size:15px;">₹ ' . $servicePrice . '</p>';
                // Check if user is logged in before adding to cart
                if (isset($_SESSION['id'])) {
                    echo '<button><a href="service_confirmation.php?id=' . urlencode($serviceId) . '" class="add-to-cart-link" style="color: white !important; text-decoration: none !important;">Add To Cart</a> <i class="fa-solid fa-cart-shopping"></i></button>';
                } else {
                    echo '<button><a href="login.php" class="add-to-cart-link">Login to Add To Cart</a></button>';
                }
                echo '</div>';
            }
            mysqli_free_result($result);
        } else {
            echo "Error: " . mysqli_error($con);
        }

        mysqli_close($con);
        ?>
    </div>
</div>


<!-- This empty div will be populated with the output of add-service.php -->

<!-- Display the input field and button for adding a new service -->

</body>
</html>
