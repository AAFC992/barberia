<?php
// public/reservar.php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form_reserva.php');
    exit;
}

// Recoger y sanitizar
$first_name = trim($_POST['first_name'] ?? '');
$last_name  = trim($_POST['last_name'] ?? '');
$email      = trim($_POST['email'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$employee_id = intval($_POST['employee_id'] ?? 0);
$service_id  = intval($_POST['service_id'] ?? 0);
$start_time  = trim($_POST['start_time'] ?? '');
$payment_method = $_POST['payment_method'] ?? 'cash';

if (!$first_name || !$last_name || !$email || !$employee_id || !$service_id || !$start_time) {
    die("Faltan campos requeridos.");
}

try {
    $pdo->beginTransaction();

    // 1) Upsert usuario (buscar por email)
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user_id = $stmt->fetchColumn();
    if ($user_id) {
        $stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, phone = ? WHERE user_id = ?");
        $stmt->execute([$first_name, $last_name, $phone, $user_id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, phone) VALUES (?,?,?,?)");
        $stmt->execute([$first_name, $last_name, $email, $phone]);
        $user_id = $pdo->lastInsertId();
    }

    // 2) Obtener duración y precio del servicio
    $stmt = $pdo->prepare("SELECT duration_min, price, name FROM services WHERE service_id = ?");
    $stmt->execute([$service_id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$service) throw new Exception("Servicio no encontrado.");

    // 3) Calcular end_time
    $start_dt = new DateTime($start_time);
    $end_dt = clone $start_dt;
    $end_dt->modify('+'.$service['duration_min'].' minutes');

    // 4) Insertar appointment
    $stmt = $pdo->prepare("INSERT INTO appointments (user_id, employee_id, service_id, start_time, end_time, status) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$user_id, $employee_id, $service_id, $start_dt->format('Y-m-d H:i:s'), $end_dt->format('Y-m-d H:i:s'), 'pending']);
    $appointment_id = $pdo->lastInsertId();

    // 5) Procesar pago (si transfer -> subir voucher)
    $voucher_path = null;
    $payment_status = 'pending';
    if ($payment_method === 'transfer') {
        $upload = uploadVoucherFile('voucher');
        if (isset($upload['error'])) {
            // No abortamos la transacción, pero notificamos
            $voucher_path = null;
        } else {
            $voucher_path = $upload['path'];
        }
    } elseif ($payment_method === 'card') {
        // Aquí normalmente integrarías una pasarela. Simulamos éxito:
        $payment_status = 'completed';
    } else {
        // efectivo -> pendiente o completed según política
        $payment_status = 'pending';
    }

    $stmt = $pdo->prepare("INSERT INTO payments (appointment_id, user_id, amount, method, status, voucher_path, created_at) VALUES (?,?,?,?,?,?,NOW())");
    $amount = $service['price'];
    $stmt->execute([$appointment_id, $user_id, $amount, $payment_method, $payment_status, $voucher_path]);

    $pdo->commit();

    // Notificaciones (simuladas en log)
    $clientName = $first_name . ' ' . $last_name;
    sendEmail($email, $clientName, "Cita confirmada #$appointment_id", "<p>Tu cita para {$service['name']} está confirmada para {$start_dt->format('Y-m-d H:i')}</p>");
    // También podrías notificar al barbero (si tiene email)
    $stmt = $pdo->prepare("SELECT email, first_name, last_name FROM employees WHERE employee_id = ?");
    $stmt->execute([$employee_id]);
    $emp = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($emp && !empty($emp['email'])) {
        sendEmail($emp['email'], $emp['first_name'].' '.$emp['last_name'], "Nueva cita asignada #$appointment_id", "<p>Cliente: {$clientName}. Servicio: {$service['name']}. Hora: {$start_dt->format('Y-m-d H:i')}</p>");
    }

    // Redirigir a una página de éxito o mostrar mensaje:
    header("Location: form_reserva.php?success=1");
    exit;

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    die("Error al crear reserva: " . $e->getMessage());
}
