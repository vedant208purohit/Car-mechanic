<!-- render-services.php -->
<?php
include_once("../includes/config.php");

$query = "SELECT id, service_name, service_price FROM services";
$result = mysqli_query($con, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $serviceId = $row['id'];
        $serviceName = $row['service_name'];
        $servicePrice = $row['service_price'];

        echo '<div class="box style">';
        echo '<img src="../admin/upload/' . $serviceId . '.png">';
        echo '<h3>' . $serviceName . '</h3>';
        echo '<p style="text-align: center;font-size:15px;">₹ ' . $servicePrice . '</p>';
        echo '<button><a href="service_confirmation.php?id=' . urlencode($serviceId) . '" class="link">Add To Cart</a> <i class="fa-solid fa-cart-shopping"></i></button>';
        echo '</div>';
    }
    mysqli_free_result($result);
} else {
    echo "Error: " . mysqli_error($con);
}

mysqli_close($con);
?>
