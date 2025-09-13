<?php
// includes/functions.php
require_once __DIR__ . '/config.php';

/**
 * sendEmail: versión simple que escribe un log en lugar de enviar correos reales.
 * Esto evita instalar PHPMailer mientras pruebas localmente.
 */
function sendEmail($toEmail, $toName, $subject, $bodyHtml) {
    $logfile = __DIR__ . '/email_log.txt';
    $content = "[".date('Y-m-d H:i:s')."] To: $toName <$toEmail>\nSubject: $subject\n$bodyHtml\n\n";
    file_put_contents($logfile, $content, FILE_APPEND);
    return true;
}

/**
 * uploadVoucherFile: maneja la subida segura de comprobantes (voucher).
 * Devuelve ['path'=>'uploads/vouchers/xxx.pdf'] o ['error'=>'mensaje'].
 */
function uploadVoucherFile($fieldName = 'voucher') {
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return ['error' => 'No se subió ningún archivo o ocurrió un error.'];
    }
    $file = $_FILES[$fieldName];
    $allowed = ['image/png','image/jpeg','application/pdf'];
    if (!in_array($file['type'], $allowed)) {
        return ['error' => 'Tipo de archivo no permitido. Usa PNG/JPG/PDF.'];
    }
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = uniqid('voucher_', true) . '.' . $ext;
    $dest = VOUCHER_DIR . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['error' => 'No se pudo mover el archivo subido.'];
    }
    // Ruta relativa para guardar en BD
    return ['path' => 'uploads/vouchers/' . $name];
}
