<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['investment_amount'])) {
    $product_id = $_POST['product_id'];
    $investment_amount = $_POST['investment_amount'];

    // Perform database update or insert logic here
    // Update the product_table to store the investment details

    echo "<script>
            alert('Investment successful!');
            window.location.href = 'Product_retrive.php';
          </script>";
} else {
    echo "Invalid request.";
}
?>
