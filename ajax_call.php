<?php
include("process/connection.php");

if(isset($_POST['p_name']) && isset($_POST['c_name'])){

    $p_name = $_POST['p_name'];
    $c_name = $_POST['c_name'];

    $query = "SELECT product_price FROM product_info 
              WHERE product_name='$p_name' 
              AND company_name='$c_name'";

    $result = mysqli_query($conn, $query);

    if($row = mysqli_fetch_assoc($result)){
        echo json_encode($row);
    } else {
        echo json_encode(["product_price" => "0"]);
    }
}
?>