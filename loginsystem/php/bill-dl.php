<!-- bill-dl.php  -->
<?php
session_start();
require('fpdf.php'); // Include the FPDF library
// Check if the session contains the cart items
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    // Calculate the total amount
    $totalAmount = 0;

    // Create a new PDF instance
    $pdf = new FPDF();
    $pdf->AddPage();

    // Set font for the title
    $pdf->SetFont('Arial', 'B', 16);

    // Title
    $pdf->Cell(0, 10, 'Payment Bill', 0, 1, 'C');

    // Set font for the table headers
    $pdf->SetFont('Arial', 'B', 12);

    // Headers
    $pdf->Cell(80, 10, 'Service Name', 1);
    $pdf->Cell(40, 10, 'Price', 1);
    $pdf->Ln();

    // Set font for the table content
    $pdf->SetFont('Arial', '', 12);

    // Display each service with its name and price
    foreach ($_SESSION['cart'] as $service) {
        $pdf->Cell(80, 10, $service['name'], 1);
        $pdf->Cell(40, 10, '₹' . $service['price'], 1);
        $pdf->Ln();

        // Add the price to the total amount
        $totalAmount += $service['price'];
    }

    // Total amount
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(80, 10, 'Total Amount:', 1);
    $pdf->Cell(40, 10, '₹' . $totalAmount, 1);
    $pdf->Ln();

    // Current time
    $pdf->Cell(0, 10, 'Current Time: ' . date("Y-m-d H:i:s"), 0, 1);

    // Output the PDF to a temporary file
    $pdfFilePath = 'Payment_Bill.pdf';
    $pdf->Output($pdfFilePath, 'F');

    // Provide a link to download the PDF file
    echo "<div style='text-align: center; margin-top: 20px;'>";
    echo "<a href='$pdfFilePath' download style='text-decoration: none; color: #fff; background-color: #007bff; padding: 10px 20px; border-radius: 5px;'>Download PDF</a>";
    echo "</div>";

    // Clear the cart after generating the bill
    unset($_SESSION['cart']);
} else {
    // If the cart is empty, display a message
    echo "<div style='font-family: Arial, sans-serif; text-align: center;'>";
    echo "<p>No items in the cart.</p>";
    echo "</div>";
}
?>
