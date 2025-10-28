<?php 
// Include the connection.php file to establish a connection to the database
require('connection.php');

// Start a session to manage user sessions
session_start();

// Check if the login form is submitted
if(isset($_POST['login'])){
    // Build a SQL query to check if the email or username exists in the database
    $query="SELECT * FROM `registered_users` WHERE `email`='$_POST[email_username]' OR `username`='$_POST[email_username]'";
    // Execute the query
    $result=mysqli_query($con,$query);

    // Check if the query executed successfully
    if($result){
        // Check if there is exactly one matching user
        if(mysqli_num_rows($result)==1)
        {
            // Fetch the user details
            $result_fetch=mysqli_fetch_assoc($result);
            
            // Verify the entered password against the hashed password in the database
            if(password_verify($_POST['password'],$result_fetch['password'])){
                // Set session variables for the logged-in user
                $_SESSION['logged_in']=true;
                $_SESSION['username']=$result_fetch['username'];
                $_SESSION['categories'] = $result_fetch;  // Store user data in session
                
                // Check if "Remember Me" checkbox is selected
                if(isset($_POST['remember_me'])){
                    // Set cookies for email/username and password with a 24-hour expiration time
                    setcookie('email_username',$_POST['email_username'],time() + (60*60*24));
                    setcookie('password',$_POST['password'],time() + (60*60*24));
                }
                else
                {
                    // Unset cookies for email/username and password
                    setcookie('email_username','',time() - (60*60*24));
                    setcookie('password','',time() -(60*60*24));
                }
                
                // Redirect to the form.php page upon successful login
                header("location:index.php");
            }
            else{
                // Display an error message for incorrect password
                echo" <script>
                alert('Incorrect password');
                window.location.href='index.php';
                </script>";
            }
        }
        else{
            // Display an error message for unregistered email or username
            echo" <script>
            alert('Email or Username Not Registered');
            window.location.href='index.php';
            </script>";
        }
    }
    else{
        // Display an error message for a failed query
        echo" <script>
        alert('Cannot run Query');
        window.location.href='index.php';
        </script>";
    }
}

// Check if the register form is submitted
if(isset($_POST['register'])){
    // Build a SQL query to check if the username or email already exists in the database
    $user_exist_query= "SELECT * FROM `registered_users` WHERE `username`='$_POST[username]' OR `email`= '$_POST[email]'";
    // Execute the query
    $result = mysqli_query($con,$user_exist_query);

    // Check if the query executed successfully
    if($result){
        // Check if there is already a matching username or email
        if(mysqli_num_rows($result)>0){
            // Fetch the existing user details
            $result_fetch = mysqli_fetch_assoc($result);
            
            // Display an error message for a taken username or registered email
            if($result_fetch['username']==$_POST['username']){
                echo" <script>
                alert('$result_fetch[username] - username already taken ');
                window.location.href='index.php';
                </script>";
            }
            else{
                echo" <script>
                alert('$result_fetch[email] - Email already registered ');
                window.location.href='index.php';
                </script>";
            }
        }
        else{
            // Hash the password before storing in the database
            $password=password_hash($_POST['password'],PASSWORD_BCRYPT);
            
            // Build a SQL query to insert a new user into the database
            $query= "INSERT INTO `registered_users`(`username`, `email`, `password`) VALUES ('$_POST[username]','$_POST[email]','$password')";
            
            // Execute the query
            if(mysqli_query($con,$query))
            {
                // Display a success message for successful registration
                echo" <script>
                alert('registration successfull, Now You can Login');
                window.location.href='index.php';
                </script>";
                $_SESSION['categories'] = [
                    'username' => $_POST['username'],
                    'email' => $_POST['email'],
                    // ... (other user details you may want to store)
                ];
            }
            else{
                // Display an error message for a failed query during registration
                echo" <script>
                alert('Cannot run Query');
                window.location.href='index.php';
                </script>";
            }
        }
        
    }
    else{
        // Display an error message for a failed query
        echo "<script> alert('cannot run query');
        window.location.href='index.php';
        </script>";
    }
}
?>
