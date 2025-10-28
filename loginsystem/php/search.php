<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        <?php include "style.css"; ?>

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        h1 {
            color: #333;
            margin-top: 20px;
        }

        form {
            margin: 20px auto;
        }

        label {
            font-weight: bold;
            margin-right: 5px;
        }

        input[type="text"] {
            padding: 5px;
        }

        input[type="submit"] {
            padding: 5px 10px;
            background-color: #3498db;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        .services {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin: 20px auto;
        }

        .box {
            background-color: white;
            border: 1px solid #ddd;
            padding: 15px;
            margin: 10px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .box img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }

        h3 {
            margin-top: 10px;
            color: #333;
        }

        p {
            margin-top: 10px;
            color: #555;
        }

        button {
            margin-top: 10px;
            padding: 10px 20px;
            background-color: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
    <header>
    <h2><img src="../images/car-mechanic.png" height="85px" width="270px"></h2>
        <nav>
            <a href="index.php">HOME</a>
            <a href="services.php">SERVICES</a>
            <a href="contact.php">CONTACT</a>
            <a href="about.php">ABOUT</a>
            <a href="search.php" class="active"><i class="fa fa-search"></i></a>
        </nav>
        <?php
    if(isset($_SESSION['id']) && isset($_SESSION['name'])){
          echo "<div class='user'>$_SESSION[name] - <a href='logout.php'>LOGOUT</a></div>";
      }


        
    ?>
    </header>
    <title>Search</title>
</head>
<body>
    <h1>Service Search</h1>

    <form method="post">
        <label>Search</label>
        <input type="text" name="search">
        <input type="submit" name="submit">
    </form>

    <?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// Include your database connection file
include_once("../includes/config.php");

if (isset($_POST["submit"])) {
    $str = $_POST["search"];
    $query = "SELECT * FROM `services` WHERE service_name LIKE ?";
    $sth = $con->prepare($query);
    if (!$sth) {
        die("Error preparing query: " . $con->error);
    }
    $searchTerm = "%$str%";
    $sth->bind_param('s', $searchTerm);
    if (!$sth->execute()) {
        die("Error executing query: " . $sth->error);
    }

    // Check if query executed successfully and rows are returned
    $result = $sth->get_result();
    if ($result !== false && $result->num_rows > 0) {
        ?>
        <div class="services">
            <?php while ($row = $result->fetch_assoc()) { ?>
                <div class="box">
                    <?php
                    // Generate the image file path based on service name
                    $imagePath = "../admin/" . $row['service_image']; // Assuming the images have .png extension


                    // Check if image exists
                    if (file_exists($imagePath)) {
                        ?>
                        <img src="<?php echo $imagePath; ?>" alt="<?php echo $row['service_name']; ?> Image">
                        <?php
                    } else {
                        echo "Image not found!";
                    }
                    ?>
                    <h3><?php echo $row['service_name']; ?></h3>
                    <p>₹ <?php echo $row['service_price']; ?></p>
                    <p><?php echo $row['service_description']; ?></p>
                    <?php 
                    if (isset($_SESSION['id'])) {
                        echo '<button><a href="service_confirmation.php?id=' . urlencode($row['id']) . '" class="add-to-cart-link">Add To Cart</a> <i class="fa-solid fa-cart-shopping"></i></button>';
                    } else {
                        echo '<button><a href="login.php" class="add-to-cart-link">Login to Add To Cart</a></button>';
                    }
                    ?>
                </div>
            <?php } ?>
        </div>
    <?php
    } else {
        echo '<div class="error">No results found</div>';
    }
}
?>







<!-- Add your HTML form for searching here -->



</body>
</html>
