<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Captura de Datos</title>
  <script src="https://kit.fontawesome.com/a2e0e6ad65.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="assets/styles/style.css" />
</head>

<body>
  <div class="dive">
    <h1>Captura de datos personales</h1>
    <br />
    <h2>Ingresa los datos que se te piden</h2>
    <br />
    <p>Mi segunda encuesta</p>
    <hr />

    <!-- Formulario que envía a resultados.php vía POST -->
    <form action="resultados.php" method="POST">
      <label for="nombre">Nombre:</label>
      <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required />
      <br />

      <label for="edad">Edad:</label>
      <input type="number" id="edad" name="edad" min="0" max="120" required />
      <br />

      <label for="ciudad">Ciudad donde vives:</label>
      <input type="text" id="ciudad" name="ciudad" placeholder="Ej. Guadalajara" required />
      <br />

      <label for="pasatiempo">Pasatiempo favorito:</label>
      <input type="text" id="pasatiempo" name="pasatiempo" placeholder="Ej. Leer, fútbol, música" required />
      <br />

      <button type="submit" class="btn-primario">
        <i class="fa-solid fa-paper-plane"></i> Ingresar datos
      </button>
    </form>
  </div>
</body>

</html>