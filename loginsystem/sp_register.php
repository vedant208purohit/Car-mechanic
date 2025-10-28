<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Register</title>
</head>
<body>
    <div class="container">
        <div class="box form-box">

        <?php
        
        include("includes/config.php");
       if(isset($_POST['submit'])){
                $username = mysqli_real_escape_string($con, $_POST['username']);
                $email = mysqli_real_escape_string($con, $_POST['email']);
                $age = mysqli_real_escape_string($con, $_POST['age']);
                $password = mysqli_real_escape_string($con, $_POST['password']);
                $cpassword = mysqli_real_escape_string($con, $_POST['cpassword']);

              

        //verifying the unique email

        $verify_query = mysqli_query($con,"SELECT email FROM service_provider WHERE email='$email'");
         
        if(mysqli_num_rows($verify_query)  !=0 ){
            echo "<div class='message'>
                    <p>This email is used, Try another One Please! </p>
                  </div> <br>";
            echo "<a href='javascript:self.history.back()'><button class='btn'>Go Back</button>";
        }
        else{
            if($password == $cpassword){

                mysqli_query($con,"INSERT INTO service_provider(username,email,age,password,cpassword) VALUES('$username','$email','$age','$password','$cpassword')") or die("Error Occured");
                
                echo "<div class='message'>
                <p>Registration Successful !</p>
                </div> <br>";
                echo "<a href='sp_login.php'><button class='btn'>Login Now</button>";
            }else{
                echo "<div class='message'>
                    <p>Password are not matched!</p>
                  </div> <br>";
            echo "<a href='javascript:self.history.back()'><button class='btn'>Go Back</button>";
            }
        }

        }else{

        
        
        ?>


            <header>Service Provider Sign Up</header>
            <form action="" method="post">
                <div class="field input">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" >
                </div>

                <div class="field input">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" required>
                </div>

                <div class="field input">
                    <label for="age">Age</label>
                    <input type="number" name="age" id="age" autocomplete="off">
                </div>

                <div class="field input">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="password">Confirm Password</label>
                    <input type="password" name="cpassword" id="cpassword" autocomplete="off" required>
                </div>

                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Register" required>
                </div>

                <div class="links">
                    Already have an account? <a href="sp_login.php">Sign In</a>
                </div>

            </form>
        </div>
        <?php } ?>
    </div>
</body>
</html>