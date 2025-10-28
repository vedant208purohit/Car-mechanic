<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include_once('../includes/config.php');
if (strlen($_SESSION['adminid'] == 0)) {
    header('location:logout.php');
} else {

    // Code for Updation
    if (isset($_POST['update'])) {
        $service_name = $_POST['service_name'];
        $service_description = $_POST['service_description'];
        $service_price = preg_replace('/[^\d.]/', '', $_POST['service_price']); // Remove non-numeric characters, including ₹
        $userid = $_GET['id'];
    
        $msg = mysqli_query($con, "UPDATE services SET service_name='$service_name', service_description='$service_description', service_price='$service_price' WHERE id='$userid'");
    
        if ($msg) {
            echo "<script>alert('Profile updated successfully');</script>";
            echo "<script type='text/javascript'> document.location = 'manage-services.php'; </script>";
        }
    }
    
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
    <title>Edit Profile | Registration and Login System</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
    <link href="../bootstrap/css/styles.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    <?php include_once('includes/navbar.php'); ?>
    <div id="layoutSidenav">
        <?php include_once('includes/sidebar.php'); ?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <?php
                    $userid = $_GET['id'];
                    $query = mysqli_query($con, "select * from services where id='$userid'");
                    while ($result = mysqli_fetch_array($query)) {
                    ?>
                        <h1 class="mt-4"><?php echo $result['service_name']; ?>'s Profile</h1>
                        <div class="card mb-4">
                            <form method="post">
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>Service Name</th>
                                            <td><input class="form-control" id="service_name" name="service_name" type="text" value="<?php echo $result['service_name']; ?>" required /></td>
                                        </tr>
                                        <tr>
                                            <th>Service Description</th>
                                            <td><input class="form-control" id="service_description" name="service_description" type="text" value="<?php echo $result['service_description']; ?>" required /></td>
                                        </tr>
                                        <tr>
                                        <tr>
    <th>Service Price</th>
    <td><input class="form-control" id="service_price" name="service_price" type="text" value="₹ <?php echo $result['service_price']; ?>" required /></td>
</tr>

                                        </tr>
                                        <tr>
                                            <th>Reg. Date</th>
                                            <td colspan="3"><?php echo $result['posting_date']; ?></td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align:center ;"><button type="submit" class="btn btn-primary btn-block" name="update">Update</button></td>
                                        </tr>
                                    </table>
                                </div>
                            </form>
                        </div>
                    <?php } ?>
                </div>
            </main>
            <?php include('../includes/footer.php'); ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="../js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" crossorigin="anonymous"></script>
    <script src="../js/datatables-simple-demo.js"></script>
</body>

</html>
