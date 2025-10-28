<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include_once('../includes/config.php');

if (strlen($_SESSION['adminid'] == 0)) {
    header('location:logout.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>User Profile | Registration and Login System</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
    <link href="../bootstrap/css/styles.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">
    <?php include_once('includes/navbar.php');?>
    <div id="layoutSidenav">
        <?php include_once('includes/sidebar.php');?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Add Services</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="manage-services.php">Manage Services</a></li>
                    </ol>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Add Services</h1>
                        <!-- Add your form to add new services here -->
                        <!-- Updated form with an image upload field -->
                        <form method="post" action="process-add-service.php" enctype="multipart/form-data">
    <label for="service_name">Service Name:</label>
    <input type="text" name="service_name" required>

    <label for="service_description">Service Description:</label>
    <input type="text" name="service_description" required>

    <label for="service_price">Service Price:</label>
    <input type="text" name="service_price" required>

    <label for="service_image">Service Image:</label>
    <input type="file" name="service_image" accept="image/*" required>

    <button type="submit" name="add">Add Service</button>
</form>

                    </div>
                </div>
            </main>
            <?php include('../includes/footer.php');?>
        </div>
    </div>
    <!-- ... scripts ... -->
</body>
</html>
