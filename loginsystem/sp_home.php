<?php
    session_start();

    include("includes/config.php");
    if(!isset($_SESSION['valid'])){
        header("Location: index.php");
    }
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/style.css">
    <title>Home</title>
</head>
<body>
    <header class="header">
        <nav>

            <div class="logo">
                <img src="img/logo.jpg" alt="img">
            </div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="contact.htnl">Contact</a></li>
            </ul>  
            
            <div class="sb-example-1">
                <div class="search">
                    <input type="text" class="searchTerm" placeholder=" What are you looking for..?">
                    <button type="submit" class="searchButton">
                    <i class="fa fa-search"></i>
                    </button>
                </div>
            </div>
            <ul>
                <li> 


                    <div class="dropdown">
                        <!-- <button class="dropbtn">Dropdown</button> -->
                        <button class="login-btn"> Add Details &nbsp; <i class="fa-solid fa-caret-down"></i> </button>
                        <div class="dropdown-content">
                            <a href="cust_login.php">Personal Details</a>
                            <a href="sp_login.php">Business Details</a>
                        </div>
                    </div>

                    <?php 
                        
                        $id = $_SESSION['id'];
                        $query = mysqli_query($con,"SELECT * FROM service_provider WHERE id=$id");

                        while($result = mysqli_fetch_assoc($query)){
                        $res_Uname = $result['username'];
                        $res_Email = $result['email'];
                        $res_Age = $result['age'];
                        $res_id = $result['id'];
                    }

                    echo "<a href='sp_edit.php?Id=$res_id'>Change Profile</a>";
                    ?>
                </li> 

                <li> 
                    <a href="logout.php"> 
                            <button class="logout-btn">Logout</button>
                    </a>
                </li>
            </ul>
            <div class="right-links">

                         <?php 
            
                            $id = $_SESSION['id'];
                            $query = mysqli_query($con,"SELECT * FROM service_provider WHERE id=$id");

                            while($result = mysqli_fetch_assoc($query)){
                                $res_Uname = $result['username'];
                                $res_Email = $result['email'];
                                $res_Age = $result['age'];
                                $res_id = $result['id'];
                            }
            
                        
                        ?>  
                   
            </div> 
                    
        </nav>
    </header>

    <main>

        <div class="main-box top" >
            <div class="top">
                <div class="box">
                    <p>Hello <b> <?php echo $res_Uname?></b>! Welcome to <b>MagicHour</b></p>
                </div>
            </div>
        </div>   
    </main>
    
</body>
</html>