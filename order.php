<?php
session_start();
include("connection.php");

if(isset($_POST['submit']))
{
    $product_name = $_POST['product_name'];
    $company_name = $_POST['company_name'];
    $product_price = $_POST['product_price'];
    $cust_name = $_POST['cust_name'];
    $cust_mobile = $_POST['cust_mobile'];
    $cust_address = $_POST['cust_address'];
    
	$order_by = $_SESSION['login_id'];

$query = "INSERT INTO order_info 
(product_name, company_name, product_price, cust_name, cust_mobile, cust_address, order_by) 
VALUES 
('$product_name','$company_name','$product_price','$cust_name','$cust_mobile','$cust_address','$order_by')";

    if(mysqli_query($conn, $query)){
        echo "<script>alert('Order Placed Successfully'); window.location='../view_orders.php';</script>";
    } else {
        die("Insert Error: " . mysqli_error($conn));
    }
}
?>