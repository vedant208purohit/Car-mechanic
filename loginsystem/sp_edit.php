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
    <link rel="stylesheet" href="css/style.css">
    <title>Change Profile</title>
</head>
<body>
    
    <div class="container">
        <div class="box form-box">
            <?php 
                if(isset($_POST['submit'])){
                    $username = $_POST['username'];
                    $email = $_POST['email'];
                    $age = $_POST['age'];

                    $id = $_SESSION['id'];

                    $edit_query = mysqli_query($con,"UPDATE service_provider SET username='$username', email='$email', age='$age' WHERE id=$id ") or die("Error Occurred");

                    if($edit_query){
                        echo "<div class='message'>
                                <p>Profile Updated!</p>
                            </div> <br>";
                        echo "<a href='sp_home.php'><button class='btn'>Go Home</button>";
                    }
                } else {
                    
                $id = $_SESSION['id'];
                $query = mysqli_query($con,"SELECT * FROM service_provider WHERE id=$id" );
                
                while($result = mysqli_fetch_assoc($query)){
                    $res_Uname = $result['username'];
                    $res_Email = $result['email'];
                    $res_Age = $result['age'];
                }
            ?>
            <header>Change Profile</header>
            <form action="" method="post">
                <div class="field input">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" value="<?php echo $res_Uname; ?>" autocomplete="off">
                </div>

                <div class="field input">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?php echo $res_Email; ?>" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="age">Age</label>
                    <input type="number" name="age" id="age" value="<?php echo $res_Age; ?>" autocomplete="off">
                </div>

                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Update" required>
                </div>


            </form>
        </div>
        <?php } ?>
    </div>
</body>
</html>