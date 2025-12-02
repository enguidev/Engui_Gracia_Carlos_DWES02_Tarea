<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hundir la flota</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <!-- Título -->
  <h1>Hundir la flota</h1>

  <!-- Tablero -->
  <!-- Formulario -->
  <form method="POST" id="formulario">

    <!-- Tabla -->
    <table>
      <!-- incluimos el archivo tablero.php que creará la tabla de 10 x 10 -->
      <?php include "tablero.php"; ?>
    </table>


  </form>

  <!-- Incluimos el archivo gestionar_barcos.php donde -->
  <?php include "gestionar_barcos.php"; ?>

</body>

</html>