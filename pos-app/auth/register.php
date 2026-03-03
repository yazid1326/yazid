<?php include "../config/database.php";

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users (name,email,password) VALUES ('$name','$email','$password')");
    header("Location: login.php");
}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="container">
<div class="card">
<h2>Register</h2>
<form method="POST">
<input type="text" name="name" placeholder="Nama" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="register">Daftar</button>
</form>
</div>
</div>