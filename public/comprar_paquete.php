<?php
require_once __DIR__ . '/../includes/config.php';

$user_id = $_POST['user_id'];
$package_id = $_POST['package_id'];

// Obtener info del paquete
$stmt = $pdo->prepare("SELECT * FROM packages WHERE package_id=?");
$stmt->execute([$package_id]);
$pkg = $stmt->fetch(PDO::FETCH_ASSOC);

$sessions = (int)$pkg['sessions'];
$base_price = (float)$pkg['base_price'];
$total_price = $base_price * $sessions;

$discount = 0;
if ($sessions >= 1 && $sessions <= 5) $discount = 0.10;
elseif ($sessions >= 6 && $sessions <= 10) $discount = 0.15;

$final_price = $total_price * (1 - $discount);

$stmt = $pdo->prepare("INSERT INTO package_purchases (user_id,package_id,remaining_sessions) VALUES (?,?,?)");
$stmt->execute([$user_id,$package_id,$sessions]);

echo "✅ Paquete comprado. Precio final con descuento: $".$final_price;
