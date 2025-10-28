<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include_once('../includes/config.php');

if (strlen($_SESSION['adminid'] == 0)) {
    header('location:logout.php');
    exit();
}

if (isset($_POST['add'])) {
    // Get form data
    $service_name = $_POST['service_name'];
    $service_description = $_POST['service_description'];
    $service_price = $_POST['service_price'];

    // File upload handling
    $target_dir = "upload/";  // Directory where images will be stored
    $target_file = $target_dir . basename($_FILES["service_image"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if the image file is a valid image
    $check = getimagesize($_FILES["service_image"]["tmp_name"]);
    if ($check === false) {
        echo "<script>alert('File is not an image.');</script>";
        echo "<script>window.location.href = 'manage-services.php';</script>";
        $uploadOk = 0;
    }

    // Check file size
    if ($_FILES["service_image"]["size"] > 500000) {
        echo "<script>alert('Sorry, your file is too large.');</script>";
        echo "<script>window.location.href = 'manage-services.php';</script>";
        $uploadOk = 0;
    }

    // Allow certain file formats
    $allowed_formats = array("jpg", "jpeg", "png", "gif");
    if (!in_array($imageFileType, $allowed_formats)) {
        echo "<script>alert('Sorry, only JPG, JPEG, PNG, and GIF files are allowed.');</script>";
        $uploadOk = 0;
    }

    // If everything is ok, try to upload file and insert into the database
    if ($uploadOk == 1 && move_uploaded_file($_FILES["service_image"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO services (service_name, service_description, service_price, service_image) VALUES ('$service_name', '$service_description', '$service_price', '$target_file')";
        $result = mysqli_query($con, $sql);

        if ($result) {
            echo "<script>alert('Service added successfully.');</script>";
            echo "<script>window.location.href = 'manage-services.php';</script>";
        } else {
            echo "<script>alert('Error adding service: " . mysqli_error($con) . "');</script>";
        }
    } else {
        echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
    }
} else {
    echo "<script>window.location.href = 'add-services.php';</script>";
    exit();
}
?>
