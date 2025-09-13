<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
if (!isset($_SESSION['admin_id'])) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $stmt = $pdo->prepare("INSERT INTO employees (first_name,last_name,email,phone) VALUES (?,?,?,?)");
    $stmt->execute([$fname,$lname,$email,$phone]);
}

$barberos = $pdo->query("SELECT * FROM employees")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Barberos</title></head>
<body>
<h2>Barberos</h2>
<table border="1">
<tr><th>Nombre</th><th>Email</th><th>Teléfono</th></tr>
<?php foreach ($barberos as $b): ?>
<tr><td><?= $b['first_name'].' '.$b['last_name'] ?></td><td><?= $b['email'] ?></td><td><?= $b['phone'] ?></td></tr>
<?php endforeach; ?>
</table>

<h3>Agregar barbero</h3>
<form method="POST">
  <input type="text" name="first_name" placeholder="Nombre">
  <input type="text" name="last_name" placeholder="Apellido">
  <input type="email" name="email" placeholder="Email">
  <input type="text" name="phone" placeholder="Teléfono">
  <button type="submit">Agregar</button>
</form>
</body>
</html>
