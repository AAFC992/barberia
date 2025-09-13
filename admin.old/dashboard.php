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
</head>
<body>
  <h1>Panel de Barbería</h1>
  <ul>
    <li><a href="barberos.php">Gestionar barberos</a></li>
    <li><a href="servicios.php">Gestionar servicios</a></li>
    <li><a href="citas.php">Ver citas</a></li>
    <li><a href="paquetes.php">Paquetes</a></li>
    <li><a href="pagos.php">Pagos</a></li>
    <li><a href="logout.php">Salir</a></li>
  </ul>
</body>
</html>
