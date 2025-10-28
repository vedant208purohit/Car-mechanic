<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">


  <title>About</title>
<style>
<?php 
    include "style.css";
?>
  .img-founder {
    display: flex;
    justify-content: space-between;
  }
  .founder {
    text-align: center;
  }
  .founder img {
    display: block;
    margin: 0 auto;
    /* Adjust image styling as needed */
  }
  .co h4 {
    color: #333333;
    margin-top: 10px;
  }
  .co span {
    color: black;
  }
</style>
<header>
<h2><img src="../images/car-mechanic.png" height="85px" width="200px"></h2>
    <nav>
      <a href="index.php">HOME</a>
      <a href="services.php">SERVICES</a>
      <a href="contact.php">CONTACT</a>
      <a href="about.php" class="active">ABOUT</a>
      <a href="search.php"><i class="fa fa-search"></i></a>
    </nav>
    <?php
    session_start();
    if(isset($_SESSION['id']) && isset($_SESSION['name'])){
          echo "<div class='user'>$_SESSION[name] - <a href='logout.php'>LOGOUT</a></div>";
      }
    ?>
</header>
<img src="../images/car1.png" height="500px" width="100%">

<h1 class="section-title" style="color: black; margin-top: 30px; margin-left: 100px; font-weight: 700;">Car-Mechanic aims to be the best of both worlds - Reliable and Cost-effective Car Services</h1>
<br>
<h3 class="section-subtitle" style="color: black; margin-top: 30px; margin-left: 100px; font-weight: 700;">Car Servicing, Car repairs and Car cleaning - we are your one-stop solution for all things cars.</h3>
<br>
<div class="founder">
    <h1 class="founder-title" style="color: black; margin-top: 30px; margin-left: 100px; font-weight: 700;">Core-Founders :</h1>
    <div class="img-founder">
        <div class="founder">
            <img src="../images/blank.png">
            <div class="co">
                <h4>Chavda Rajveersinh</h4>
                <span>Co-founder</span>
            </div>
        </div>
        <div class="founder">
            <img src="../images/blank.png">
            <div class="co">
                <h4>Umang Ladani</h4>
                <span>Co-founder</span>
            </div>
        </div>
        <div class="founder">
            <img src="../images/blank.png">
            <div class="co">
                <h4>Dhruv Patel</h4>
                <span>Co-founder</span>
            </div>
        </div>
        <div class="founder">
            <img src="../images/blank.png">
            <div class="co">
                <h4>Dharmik Prajapati</h4>
                <span>Co-founder</span>
            </div>
        </div>
        <div class="founder">
            <img src="../images/blank.png">
            <div class="co">
                <h4>Vedant Purohit</h4>
                <span>Co-founder</span>
            </div>
        </div>
    </div>
</div>
