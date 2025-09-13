<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Panel de control</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h1>Panel de Barbería</h1>
    <nav>
      <a href="barberos.php">Barberos</a>
      <a href="servicios.php">Servicios</a>
      <a href="logout.php">Salir</a>
    </nav>
  </div>
</div>
</body>
</html>
