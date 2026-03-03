<?php include "config/database.php";
if(!isset($_SESSION['user'])) header("Location: auth/login.php");
?>

<link rel="stylesheet" href="css/style.css">

<div class="navbar">
    Dashboard | 
    <a href="products.php" style="color:white;">Produk</a> |
    <a href="transactions.php" style="color:white;">Transaksi</a> |
    <a href="auth/logout.php" style="color:white;">Logout</a>
</div>

<div class="container">
<div class="card">
<h2>Selamat Datang, <?= $_SESSION['user']['name'] ?></h2>
</div>
</div>