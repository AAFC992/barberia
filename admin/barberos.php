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
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Barberos</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h1>Barberos</h1>
    <table>
      <tr><th>Nombre</th><th>Email</th><th>Teléfono</th></tr>
      <?php foreach ($barberos as $b): ?>
      <tr>
        <td><?= htmlspecialchars($b['first_name'].' '.$b['last_name']) ?></td>
        <td><?= htmlspecialchars($b['email']) ?></td>
        <td><?= htmlspecialchars($b['phone']) ?></td>
      </tr>
      <?php endforeach; ?>
    </table>

    <h2>Agregar barbero</h2>
    <form method="POST">
      <label>Nombre:<input type="text" name="first_name" required></label>
      <label>Apellido:<input type="text" name="last_name" required></label>
      <label>Email:<input type="email" name="email"></label>
      <label>Teléfono:<input type="text" name="phone"></label>
      <button type="submit">Agregar</button>
    </form>
  </div>
</div>
</body>
</html>
