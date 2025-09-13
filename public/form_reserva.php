<?php
// public/form_reserva.php
require_once __DIR__ . '/../includes/config.php';

// traer barberos y servicios
$barberos = $pdo->query("SELECT employee_id, first_name, last_name FROM employees ORDER BY first_name")->fetchAll(PDO::FETCH_ASSOC);
$servicios = $pdo->query("SELECT service_id, name, price FROM services ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="es">

  <section style="margin-top:40px">
  <h2>Sobre Nosotros</h2>
  <img src="<?= BASE_URL ?>/Design/images/about-1.jpg" alt="Sobre nosotros" style="max-width:100%;border-radius:12px">
  <p>En Winner Barbershop ofrecemos cortes y servicios de alta calidad, con barberos expertos y ambiente profesional.</p>
</section>

<section style="margin-top:40px">
  <h2>Nuestros Trabajos</h2>
  <img src="<?= BASE_URL ?>/Design/images/portafolio-1.jpg" alt="Portafolio" style="max-width:100%;border-radius:12px">
</section>

<section style="margin-top:40px;display:flex;gap:20px">
  <div style="flex:1;text-align:center">
    <img src="<?= BASE_URL ?>/Design/images/team-1.jpg" alt="Barbero 1" style="width:180px;border-radius:50%">
    <p>Winner - Especialista en cortes clásicos</p>
  </div>
</section>

<section style="margin-top:40px;padding:40px;background:#f9f9f9;border-radius:12px;text-align:center">
  <h2>Testimonios</h2>
  <img src="<?= BASE_URL ?>/Design/images/testimonial.jpg" alt="Testimonios" style="max-width:100%;border-radius:12px;margin-bottom:20px">
  <blockquote>"Excelente servicio, ambiente increíble. ¡Recomendado 100%!"</blockquote>
</section>


<head>
  <meta charset="utf-8">
  <title>Reservar cita - Barbería</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container">
    <header style="display:flex;align-items:center;gap:16px;margin-bottom:20px">
      <img src="<?= BASE_URL ?>/Design/images/barbershop_logo.png" alt="logo" style="height:64px">
      <div>
        <h2 style="margin:0">Winner Barbershop</h2>
        <small style="color:#666">Reserva tu cita</small>
      </div>
    </header>

    <div class="card">
      <h1>Reserva tu cita</h1>
      <form action="reservar.php" method="POST" enctype="multipart/form-data">

        <label>Nombre:
          <input type="text" name="first_name" required>
        </label>

        <label>Apellido:
          <input type="text" name="last_name" required>
        </label>

        <label>Email:
          <input type="email" name="email" required>
        </label>

        <label>Teléfono:
          <input type="text" name="phone">
        </label>

        <label>Servicio:
          <select name="service_id" required>
            <option value="">-- Selecciona un servicio --</option>
            <?php foreach($servicios as $s): ?>
              <option value="<?= $s['service_id'] ?>">
                <?= htmlspecialchars($s['name']) ?> (<?= '$'.$s['price'] ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </label>

        <label>Barbero:
          <select name="employee_id" required>
            <option value="">-- Selecciona un barbero --</option>
            <?php foreach($barberos as $b): ?>
              <option value="<?= $b['employee_id'] ?>">
                <?= htmlspecialchars($b['first_name'].' '.$b['last_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </label>

        <label>Fecha y hora:
          <input type="datetime-local" name="start_time" required>
        </label>

        <label>Forma de pago:
          <select name="payment_method" id="payment_method" onchange="toggleVoucher()" required>
            <option value="cash">Efectivo</option>
            <option value="card">Tarjeta</option>
            <option value="transfer">Transferencia</option>
          </select>
        </label>

        <div id="voucher" style="display:none;margin-top:8px">
          <label>Subir comprobante (transferencia):
            <input type="file" name="voucher" accept="image/*,application/pdf">
          </label>
        </div>

        <div style="margin-top:12px">
          <button class="btn" type="submit">Reservar</button>
        </div>
      </form>
    </div>
  </div>

<script>
function toggleVoucher(){
  var m = document.getElementById('payment_method').value;
  document.getElementById('voucher').style.display = (m === 'transfer') ? 'block' : 'none';
}
</script>
</body>
</html>
