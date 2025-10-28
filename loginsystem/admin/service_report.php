<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include_once('../includes/config.php');

if (strlen($_SESSION['adminid']) == 0) {
    header('location:logout.php');
    exit(); // Stop script execution after redirection
}
// Check if 'user_id' session variable is set
if (!isset($_SESSION['user_id'])) {
    // Redirect or handle the case where 'user_id' is not set
    header('location: logout.php');
    exit(); // Stop script execution after redirection
}

$userId = $_SESSION['user_id'];

// Fetch user's name and car company from the users table
$user_query = mysqli_query($con, "SELECT fname, car_company FROM users WHERE id = ".$userId);
$user_row = mysqli_fetch_assoc($user_query);

// Function to delete a payment record
function deletePaymentRecord($con, $id) {
    $query = "DELETE FROM payment WHERE id='$id'";
    $result = mysqli_query($con, $query);
    if ($result) {
        return true;
    } else {
        return false;
    }
}

// Check if the delete request is received via AJAX
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $adminid = $_GET['id'];
    $delete_result = deletePaymentRecord($con, $adminid);
    if ($delete_result) {
        echo json_encode(['success' => true]);
        exit(); // Stop script execution after sending JSON response
    } else {
        echo json_encode(['success' => false]);
        exit(); // Stop script execution after sending JSON response
    }
}

// Fetch payment records
$query = "SELECT * FROM payment";
$result = mysqli_query($con, $query);

if (!$result) {
    // Error handling: Print SQL error if query fails
    echo "Error: " . mysqli_error($con);
}

// Check if any payment records exist
if (mysqli_num_rows($result) > 0) {
    $payment_records = mysqli_fetch_all($result, MYSQLI_ASSOC);
} else {
    // Debugging: Print a message if no payment records found
    echo "No payment records found";
    $payment_records = []; // Initialize an empty array if no records found
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <meta name="description" content=""/>
    <meta name="author" content=""/>
    <title>Service Report | Registration and Login System</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet"/>
    <link href="../bootstrap/css/styles.css" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js"
            crossorigin="anonymous"></script>

</head>
<body class="sb-nav-fixed">
<?php include_once('includes/navbar.php'); ?>
<div id="layoutSidenav">
    <?php include_once('includes/sidebar.php'); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">Service Report</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Service Report</li>
                </ol>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Service Details
                    </div>
                    <div class="card-body">

                        <table id="datatablesSimple" class="table">
                            <thead>
                            <tr>
        <th>Sno.</th>
        <th>Name</th>
        <th>Car Company</th>
        <th>Service Name</th>
        <th>Service Price (₹)</th>
        <th>Payment ID</th>
        <th>Added Date</th>
        <th>Action</th>
    </tr>

                            </thead>
                            <tbody>
                            <?php
                            $cnt = 1;
                            foreach ($payment_records as $row) {
                                ?>
                                    <tr>
            <td><?php echo $cnt; ?></td>
            <td><?php echo $userrow['fname']; ?></td> <!-- Display car_company from payment record -->
            <td><?php echo $userrow['car_company']; ?></td> <!-- Display car_company from payment record -->
            <td><?php echo $row['service_name']; ?></td>
            <td>₹ <?php echo $row['service_price']; ?></td>
            <td><?php echo $row['payment_id']; ?></td>
            <td><?php echo $row['added_date']; ?></td>
            <td>
                <a href="javascript:void(0);" onclick="deleteRecord(<?php echo $row['id']; ?>)"
                   class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>

                                <?php $cnt++;
                            } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
        <?php include('../includes/footer.php'); ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
<script src="../js/scripts.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" crossorigin="anonymous"></script>
<script src="../js/datatables-simple-demo.js"></script>

<script>
    function deleteRecord(id) {
        if (confirm('Do you really want to delete?')) {
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    var response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        alert('Payment record deleted');
                        window.location.reload(); // Reload the page after deletion
                    } else {
                        alert('Failed to delete payment record');
                    }
                }
            };
            xhr.open('GET', '<?php echo $_SERVER['PHP_SELF']; ?>?action=delete&id=' + id, true);
            xhr.send();
        }
    }
</script>
</body>
</html>
