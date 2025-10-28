<?php

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Include the FPDF library
require('fpdf/fpdf.php');

// Check if the session contains the cart items
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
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
    $pdf->Cell(120, 10, 'Service Name', 1);
    $pdf->Cell(60, 10, 'Price', 1);
    $pdf->Ln();

    // Set font for the table content
    $pdf->SetFont('Arial', '', 12);

    // Initialize total amount
    $totalAmount = 0;

    // Display each service with its name and price
    foreach ($_SESSION['cart'] as $service) {
        $pdf->Cell(120, 10, $service['name'], 1);
        $pdf->Cell(60, 10,$service['price'] . 'Rs', 1); // Assuming currency symbol is '₹'
        $pdf->Ln();

        // Add the price to the total amount
        $totalAmount += $service['price'];
    }

    // Total amount
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(120, 10, 'Total Amount:', 1);
    $pdf->Cell(60, 10,$totalAmount. 'Rs', 1); // Assuming currency symbol is '₹'
    $pdf->Ln();

    // Current time
    $pdf->Cell(0, 10, 'Current Time: ' . date("Y-m-d H:i:s"), 0, 1);

    // Thank you message
    $pdf->Ln();
    $pdf->SetFont('Arial', 'I', 12); // Italic font
    $pdf->SetTextColor(255, 0, 0); // Red color
    $pdf->MultiCell(0, 10, 'Thank you for trusting us. You will be contacted at your phone number and email, and the service will be provided within two days.');

    // Output the PDF to a temporary file

    // Output the PDF to a temporary file
    $pdfFilePath = 'Payment_Bill.pdf';
    $pdf->Output($pdfFilePath, 'F');

    // Provide a link to open the PDF file in the browser
    echo "<div style='text-align: center; margin-top: 20px;'>";
    echo "<a href='$pdfFilePath' target='_blank' style='text-decoration: none; color: #fff; background-color: #007bff; padding: 10px 20px; border-radius: 5px;'>View PDF</a>";
    echo "</div>";

    // Clear the cart after generating the bill
    unset($_SESSION['cart']);
} else {
    // If the cart is empty, display a message
    echo "<div style='font-family: Arial, sans-serif; text-align: center;'>";
    echo "<p>No items in the cart.</p>";
    echo "</div>";
}

// Provide a link to go back to the home page
echo "<div style='text-align: center; margin-top: 20px;'>";
echo "<a href='index.php' style='text-decoration: none; color: #333; background-color: #f2f2f2; padding: 10px 20px; border-radius: 5px;'>Back to Home</a>";
echo "</div>";
?>
