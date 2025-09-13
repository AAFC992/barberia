<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
if (!isset($_SESSION['admin_id'])) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $duration = $_POST['duration_min'];
    $price = $_POST['price'];
    $stmt = $pdo->prepare("INSERT INTO services (name,duration_min,price) VALUES (?,?,?)");
    $stmt->execute([$name,$duration,$price]);
}

$servicios = $pdo->query("SELECT * FROM services")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Servicios</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h1>Servicios</h1>
    <table>
      <tr><th>Servicio</th><th>Duración (min)</th><th>Precio</th></tr>
      <?php foreach ($servicios as $s): ?>
      <tr>
        <td><?= htmlspecialchars($s['name']) ?></td>
        <td><?= htmlspecialchars($s['duration_min']) ?></td>
        <td>$<?= htmlspecialchars($s['price']) ?></td>
      </tr>
      <?php endforeach; ?>
    </table>

    <h2>Agregar servicio</h2>
    <form method="POST">
      <label>Nombre:<input type="text" name="name" required></label>
      <label>Duración (min):<input type="number" name="duration_min" required></label>
      <label>Precio:<input type="number" step="0.01" name="price" required></label>
      <button type="submit">Agregar</button>
    </form>
  </div>
</div>
</body>
</html>
