<?php include "config/database.php";
if(!isset($_SESSION['user'])) header("Location: auth/login.php");

$products = $conn->query("SELECT * FROM products");
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">
<div class="card">
<h2>Buat Transaksi</h2>
<form method="POST" action="transaction_process.php">
<select name="product_id">
<?php while($p = $products->fetch_assoc()){ ?>
<option value="<?= $p['id'] ?>">
<?= $p['name'] ?> - Stok: <?= $p['stock'] ?>
</option>
<?php } ?>
</select>

<input type="number" name="quantity" placeholder="Jumlah" required>
<button name="buy">Proses</button>
</form>
</div>
</div>