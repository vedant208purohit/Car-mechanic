<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include_once('../includes/config.php');
if (strlen($_SESSION['adminid'] == 0)) {
    header('location:logout.php');
} else {
    // for deleting user
    if (isset($_GET['id'])) {
        $adminid = $_GET['id'];
        $msg = mysqli_query($con, "delete from services where id='$adminid'");
        if ($msg) {
            echo "<script>alert('Data deleted');</script>";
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
        <title>Manage Users | Registration and Login System</title>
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
                        <h1 class="mt-4">Manage Services</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Manage Services</li>
                        </ol>

                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Registered Services Details
                            </div>
                            <a href="add-service.php" class="btn btn-primary">Add Services<i class="fa-solid fa-plus" style="color:white;"></i></a>

                            <div class="card-body">
                                <table id="datatablesSimple">
                                <thead>
    <tr>
        <th>Sno.</th>
        <th>Service Name</th>
        <th>Service Description</th>
        <th>Service Price (₹)</th>
        <th>Reg. Date</th>
        <th>Action</th>
    </tr>
</thead>
<tbody>
    <?php
    $ret = mysqli_query($con, "select * from services");
    $cnt = 1;
    while ($row = mysqli_fetch_array($ret)) { ?>
        <tr>
            <td><?php echo $cnt; ?></td>
            <td><?php echo $row['service_name']; ?></td>
            <td><?php echo $row['service_description']; ?></td>
            <td>₹ <?php echo $row['service_price']; ?></td>
            <td><?php echo $row['posting_date']; ?></td>
            <td>
                <a href="service-profile.php?id=<?php echo $row['id']; ?>"><i class="fas fa-edit"></i></a>
                <a href="manage-services.php?id=<?php echo $row['id']; ?>" onClick="return confirm('Do you really want to delete');"><i class="fa fa-trash" aria-hidden="true"></i></a>
            </td>
        </tr>
    <?php $cnt = $cnt + 1;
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
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="../js/scripts.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" crossorigin="anonymous"></script>
        <script src="../js/datatables-simple-demo.js"></script>
    </body>

    </html>
<?php } ?>
