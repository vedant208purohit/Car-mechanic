<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">


  <title>Contact</title>
<style>
<?php 
    include "style.css";
?>
</style>
<header>
<h2><img src="../images/car-mechanic.png" height="85px" width="200px"></h2>
    <nav>
      <a href="index.php">HOME</a>
      <a href="services.php">SERVICES</a>
      <a href="contact.php" class="active">CONTACT</a>
      <a href="about.php">ABOUT</a>
      <a href="search.php"><i class="fa fa-search"></i></a>
    </nav>
    <?php
    if(isset($_SESSION['id']) && isset($_SESSION['name'])){
          echo "<div class='user'>$_SESSION[name] - <a href='logout.php'>LOGOUT</a></div>";
      }


        
    ?>
</header>
<div class="footer" style="height:80vh;align-items:center;">
<img src="../images/car-mechanic-logo.png" height="225px" width="500px">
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