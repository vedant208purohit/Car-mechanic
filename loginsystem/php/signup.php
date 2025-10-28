<?php 
session_start();
include_once("../includes/config.php");

// Code for Registration 
if(isset($_POST['submit'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $contact = $_POST['contactno'];
    $address = $_POST['address']; // Added address field
    $car_company = $_POST['car_company'];
    // Validation for first name and last name
    if (!preg_match("/^[a-zA-Z ]*$/", $fname) || !preg_match("/^[a-zA-Z ]*$/", $lname)) {
        echo "<script>alert('First name and last name should only contain alphabets');</script>";
    } else {
        $sql = mysqli_query($con, "SELECT id FROM users WHERE email='$email'");
        $row = mysqli_num_rows($sql);

        if($row > 0) {
            echo "<script>alert('Email id already exists with another account. Please try with another email id');</script>";
        } else {
            $msg = mysqli_query($con, "INSERT INTO `users`(`fname`, `lname`, `email`, `password`, `contactno`, `address`,`car_company`) VALUES ('$fname','$lname','$email','$password','$contact','$address','$car_company')");

            if($msg) {
                                // Save fname and car_company in session variables
                    // Retrieve the id of the newly inserted user
    $userIdQuery = mysqli_query($con, "SELECT id FROM `users` WHERE `email`='$email'");
    $userIdRow = mysqli_fetch_assoc($userIdQuery);
    $userId = $userIdRow['id'];
    
    // Save the user_id in the session variable
    $_SESSION['user_id'] = $userId;

                echo "<script>alert('Registered successfully');</script>";
                echo "<script type='text/javascript'> document.location = 'login.php'; </script>";
            } else {
                echo "Not Registered";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Signup | Registration and Login System</title>
    <link href="../bootstrap/css/styles.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js" crossorigin="anonymous"></script>
    <script type="text/javascript">
        function checkpass() {
            if (document.signup.password.value != document.signup.confirmpassword.value) {
                alert(' Password and Confirm Password field does not match');
                document.signup.confirmpassword.focus();
                return false;
            }
            return true;
        }
    </script>
</head>
<body class="bg-white">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-7">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h2 align="center">Registration and Login System</h2>
                                    <hr />
                                    <h3 class="text-center font-weight-light my-4">Create Account</h3>
                                </div>
                                <div class="card-body">
                                <form method="POST" name="signup" onsubmit="return validateForm() && validateEmail();">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input class="form-control" id="fname" name="fname" type="text" placeholder="Enter your first name" required pattern="[A-Za-z ]+" title="Enter alphabets and spaces only" />
                                                    <label for="inputFirstName">First name</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input class="form-control" id="lname" name="lname" type="text" placeholder="Enter your last name" required pattern="[A-Za-z ]+" title="Enter alphabets and spaces only" />
                                                    <label for="inputLastName">Last name</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-floating mb-3">
                                        <input class="form-control" id="email" name="email" type="email" placeholder="phpgurukulteam@gmail.com" required title="Enter a valid email address" />
                                            <label for="inputEmail">Email address</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="contact" name="contactno" type="text" placeholder="1234567890" required pattern="[0-9]{10}" title="10 numeric characters only"  maxlength="10" required />
                                            <label for="inputcontact">Contact Number</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="address" name="address" type="text" placeholder="Enter your address" required />
                                            <label for="inputAddress">Address</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                        <select class="form-select" id="car_comapny" name="car_company" required>
                                         <option value="" selected>Select your car company</option>
                                         <option value="Maruti Suzuki">Maruti Suzuki </option>
                                        <option value="Hyundai">Hyundai</option>
                                        <option value="Ford">Ford</option>
                                         <!-- Add more options as needed -->
                                        </select>

                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input class="form-control" id="password" name="password" type="password" placeholder="Create a password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}" title="at least one number and one uppercase and lowercase letter, and at least 6 or more characters" required/>
                                                    <label for="inputPassword">Password</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input class="form-control" id="confirmpassword" name="confirmpassword" type="password" placeholder="Confirm password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}" title="at least one number and one uppercase and lowercase letter, and at least 6 or more characters" required />
                                                    <label for="inputPasswordConfirm">Confirm Password</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-4 mb-0">
                                            <div class="d-grid">
                                                <button type="submit" class="btn btn-primary btn-block" name="submit">Create Account</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer text-center py-3">
                                    <div class="small"><a href="login.php">Have an account? Go to login</a></div>
                                    <div class="small"><a href="index.php">Back to Home</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
        <?php include_once('includes/footer.php');?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script>
    function validateEmail() {
        var email = document.getElementById("email").value;
        var regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

        if (!regex.test(email) || !email.includes('.com')) {
            alert("Please enter a valid email address with '.com' domain.");
            return false;
        }

        return true;
    }
</script>

</body>
</html>


