<?php include "config/database.php";
if(!isset($_SESSION['user'])) header("Location: auth/login.php");

$result = $conn->query("SELECT * FROM products");
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">
<div class="card">
<h2>Tambah Produk</h2>
<form method="POST" action="product_process.php">
<input type="text" name="name" placeholder="Nama Produk" required>
<input type="number" name="price" placeholder="Harga" required>
<input type="number" name="stock" placeholder="Stok" required>
<button name="add">Tambah</button>
</form>
</div>

<div class="card">
<h2>Data Produk</h2>
<table>
<tr><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['price'] ?></td>
<td><?= $row['stock'] ?></td>
<td>
<a href="product_process.php?delete=<?= $row['id'] ?>">Hapus</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</div>
