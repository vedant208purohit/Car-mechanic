<?php
    session_start();

    
?>  


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <!-- Unicons -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css" />
    <title>Login</title>
</head>
<body>
    <div class="container">
        <i class="uil uil-times form_close"></i>
        <div class="box form-box">
        
            <?php

                include("includes/config.php");
                if(isset($_POST['submit'])){
                    $email = mysqli_real_escape_string($con,$_POST['email']);
                    $password = mysqli_real_escape_string($con,$_POST['password']);

                    $result = mysqli_query($con,"SELECT * FROM service_provider WHERE email='$email' AND password='$password' ") or die("Select Error");
                    $row = mysqli_fetch_assoc($result);

                    if(is_array($row) && !empty($row)){
                        $_SESSION['valid'] = $row['email'];
                        $_SESSION['username'] = $row['username'];
                        $_SESSION['age'] = $row['age'];
                        $_SESSION['id'] = $row['id'];
                    }else {
                        echo "<div class='message'>
                                <p>Wrong Email or Password</p>
                              </div> <br>";
                        echo "<a href='login.php'><button class='btn'>Go Back</button>";
                    }
                    if(isset($_SESSION['valid'])){
                        header("Location: sp_home.php");
                    }
                }else{

            ?>
            <header>Service Provider Login</header>
            <form action="" method="post">
                <div class="field input">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" required>
                </div>

                <div class="field input">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required>
                </div>

                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Login" required>
                </div>

                <div class="links">
                    Don't have an account? <a href="sp_register.php">Sign Up</a>
                </div>

                <div class="card-footer text-center py-3">
                        <div class="small"><a href="index.php">Back to Home Page</a></div>
                </div>

            </form>
        </div>
        <?php } ?>
    </div>
</body>
</html>
