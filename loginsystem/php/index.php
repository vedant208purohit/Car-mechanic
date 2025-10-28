<?php  include('connection.php');
      
      session_start();


      ?> 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <!DOCTYPE html>
<html lang="en">
<head>
<title>User - Login and Register</title>
  <style>
    <?php 
    include "style.css";
    ?>
  </style>

</head>
<body>
<header>
    <h2><img src="../images/car-mechanic.png" height="85px" width="200px"></h2>
    <nav>
      <a href="index.php" class="active">HOME</a>
      <a href="services.php">SERVICES</a>
      <a href="contact.php">CONTACT</a>
      <a href="about.php">ABOUT</a>
      <a href="search.php"><i class="fa fa-search"></i></a>
      <a href="view-cart.php"> <i class="fa-solid fa-cart-shopping"></i></a>
      <a href="SPLogin.php">SERVICE PROVIDER</a>
      <a href="../admin/index.php">ADMIN</a>
      <a href="login.php">LOGIN</a>
      <a href="signup.php">REGISTER</a>
    </nav>
    <?php 
        // if(isset($_SESSION['login']) && $_SESSION['login']==true){
        //  echo"<div class='user'>
        //  $_SESSION[fname] - <a href='logout.php'>LOGOUT</a> 
        //  </div>";
        // }
        if(isset($_SESSION['id']) && isset($_SESSION['name'])){
          echo "<div class='user'>$_SESSION[name] - <a href='logout.php'>LOGOUT</a></div>";
      }


        
    ?>
  
  </header>





<?php
  if(isset($_SESSION['id'])){
      echo "<h1 style='text-align:center;background-color:red;color:white;animation:hideMe 5s forwards;margin-top:0px;margin-bottom:0px;'>WELCOME TO CAR-MECHANIC - $_SESSION[name]</h1>";
  } else {
      echo "<h1 style='text-align:center;background-color:red;color:white;margin-top:0px;margin-bottom:0px;'>Please Login First </h1>";
  }

?>
<div class="cover">
<?php 
    // if(isset($_SESSION['logged_in']) && $_SESSION['logged_in']==true){
    //   echo"<h1 style='text-align:center;background-color:red;color:white;animation:hideMe 5s forwards;'>WELCOME TO CAR-MECHANIC - $_SESSION[fname]</h1>";
    // }
    // else{
    //   echo "<h1 style='text-align:center;background-color:red;color:white;'>Please Login First </h1>";
    // }


  ?>
  <img src="../images/home-screen.png" style="width:100%;">
</div>
<div class="services">
    <h1>Our Services</h1>
    <div class="boxes" id="servicesContainer">
        <?php
        include_once("../includes/config.php");

        // Fetch only 5 services from the database
        $query = "SELECT id, service_name, service_price FROM services LIMIT 5";
        $result = mysqli_query($con, $query);

        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $serviceId = $row['id'];
                $serviceName = $row['service_name'];
                $servicePrice = $row['service_price'];

                echo '<div class="box style">';
                echo '<img src="../admin/upload/' . $serviceId . '.png">';
                echo '<h3>' . $serviceName . '</h3>';
                echo '<p style="text-align: center;font-size:15px;">₹ ' . $servicePrice . '</p>';
                // Check if user is logged in before adding to cart
                if (isset($_SESSION['id'])) {
                  echo '<button><a href="service_confirmation.php?id=' . urlencode($serviceId) . '" class="add-to-cart-link">Add To Cart</a> <i class="fa-solid fa-cart-shopping"></i></button>';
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


<footer>
  <div class="footer">
  <div class="address">
    <h3>CAR MECHANIC</h3>
    <div class="para">
    <p>7th Floor, Tower A, Spaze iTech Park,</p>
    <p style="margin-top: 10px;">Sohna - Gurgaon Rd, Block S, Sector 49,</p>
    <p style="margin-top: 10px;">Gurugram, Haryana 122018</p>
    </div>

  </div>
  <div class="footer-2">
    <div class="email">
    <i class="fa-solid fa-envelope"></i>
  <span>Email</span>
  <span class="two" style="margin-left:130px">info@carmechanic</span>
    </div><br>
    <div class="phone">
    <i class="fa-solid fa-phone"></i>
    <span>Phone Number</span>
    <span class="two">9016362022</span>
    </div><br>
    <div class="days">
    <i class="fa-regular fa-calendar-days"></i>
    <span>Working Days</span>
    <span class="two">Monday-Sunday</span>
    </div><br>
    <div class="hours">
    <i class="fa-solid fa-clock"></i>
    <span>Working Hours</span>
    <span class="two">7:00AM - 9:00AM</span>
  </div>
  </div>
  </div>
  <div class="footer-3">
  <i class="fa-regular fa-copyright"></i>
  <span>2016-2023 Service Easy Technology Private Limited</span>
  </div>
</footer>

  <script>
    function popup(popup_name)
    {
      get_popup=document.getElementById(popup_name);
      if(get_popup.style.display=="flex")
      {
        get_popup.style.display="none";
      }
      else
      {
        get_popup.style.display="flex";
      }
    }

    function forgotPopup(){
      document.getElementById('login-popup').style.display="none";
      document.getElementById('forgot-popup').style.display="flex";
    }
  </script>

</body>
</html>




