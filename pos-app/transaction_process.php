<?php include "config/database.php";

if(isset($_POST['buy'])){
    $product_id = $_POST['product_id'];
    $qty = $_POST['quantity'];

    $product = $conn->query("SELECT * FROM products WHERE id=$product_id")->fetch_assoc();
    $subtotal = $product['price'] * $qty;

    $conn->query("INSERT INTO transactions (user_id,total) 
    VALUES ('".$_SESSION['user']['id']."','$subtotal')");
    $transaction_id = $conn->insert_id;

    $conn->query("INSERT INTO transaction_details 
    (transaction_id,product_id,quantity,subtotal)
    VALUES ('$transaction_id','$product_id','$qty','$subtotal')");

    $conn->query("UPDATE products SET stock=stock-$qty WHERE id=$product_id");

    header("Location: dashboard.php");
}
?>