<?php 
include "config/database.php";

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $sql = "INSERT INTO products (name,price,stock) 
            VALUES ('$name','$price','$stock')";

    if($conn->query($sql)){
        header("Location: products.php");
    } else {
        echo "Error: " . $conn->error;
    }
}

if(isset($_GET['delete'])){
    if($conn->query("DELETE FROM products WHERE id=".$_GET['delete'])){
        header("Location: products.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>