<?php
// Sanitiza para evitar XSS
function s($k)
{
  return isset($_POST[$k]) ? htmlspecialchars(trim($_POST[$k])) : '';
}
$nombre = s('nombre');
$edad = s('edad');
$ciudad = s('ciudad');
$pasatiempo = s('pasatiempo');
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>¡Resultados de datos!</title>
  <script src="https://kit.fontawesome.com/a2e0e6ad65.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="assets/styles/style.css" />
</head>

<body>
  <div class="dive2">
    <h1>Resultados</h1>

    <!-- Imagen local -->
    <div class="img-frame">
      <img src="assets/img/descarga.jpg" alt="Imagen de resultados" class="imagen-resultado" />
    </div>

    <!-- Datos capturados -->
    <div class="tarjeta">
      <h3>Datos capturados</h3>
      <p><strong>Nombre:</strong> <span id="r-nombre"><?= $nombre ?></span></p>
      <p><strong>Edad:</strong> <span id="r-edad"><?= $edad ?></span></p>
      <p><strong>Ciudad:</strong> <span id="r-ciudad"><?= $ciudad ?></span></p>
      <p><strong>Pasatiempo:</strong> <span id="r-pasatiempo"><?= $pasatiempo ?></span></p>
    </div>

    <h2>¡Bien Hecho!</h2>

    <!-- Enlace normal para volver (sin popups intrusivos) -->
    <a href="index.php" class="btn-secundario">
      <i class="fa-solid fa-rotate-left"></i> Volver
    </a>
  </div>

  <!-- Toast (mensaje de validación, sin botones, se auto-oculta) -->
  <div id="toast" class="toast" role="status" aria-live="polite">Registro creado correctamente</div>

  <script src="assets/js/app.js"></script>
</body>

</html>