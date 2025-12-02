<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Calendario</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <!-- Título -->
  <h1>Calendario</h1>

  <?php
  // Requerimos el archivo "gestionar_calendario.php"
  require_once "gestionar_calendario.php";
  ?>

  <!-- CALENDARIO -->
  <!-- Contenedor general del calendario -->
  <div id="calendario">
    <!-- Contenedor de la info de la fecha -->
    <div id="encabezado">
      <!-- Contenedor para la fecha -->
      <div id="fecha">
        <!-- Mostramos el mes y el año -->
        <!-- Si vamos a usar un echo dentro de unas etiquetas 
             de código php, podemos sustituir, en la apertura 
             de este, el literal 'php' y el 'echo' por un '='
        -->
        <?= "- " . $meses[$mes] . " " . $anio . " -"; ?>
      </div>

      <!-- Contenedor de los botones de la navegación -->
      <div id="botones">
        <!-- Formulario para mes anterior -->
        <form method="get" action="calendario.php">
          <!-- Input oculto con el valor del mes anterior -->
          <input type="hidden" name="mes" value="<?= $mesAnterior; ?>" />
          <!-- Input oculto con el valor del año anterior -->
          <input type="hidden" name="anio" value="<?= $anioAnterior; ?>" />
          <!-- Botón para enviar el formulario -->
          <button type="submit">
            << Mes Anterior</button>
        </form>

        <!-- Formulario para mes posterior -->
        <!--
        En action podríamos poner dentro de las etiquetas de php:
        echo $_SERVER['PHP_SELF'];
        por si cambiáramos el nombre del archivo calendario.php, 
        esto reenviaría el nombre del archivo sea cual sea
        -->
        <form method="get" action="calendario.php">
          <!-- Input oculto con el valor del mes posterior -->
          <input type="hidden" name="mes" value="<?= $mesPosterior; ?>" />
          <!-- Input oculto con el valor del año posterior -->
          <input type="hidden" name="anio" value="<?= $anioPosterior; ?>" />
          <!-- Botón para enviar el formulario -->
          <button type="submit">Mes Posterior >></button>
        </form>
      </div>
    </div>

    <!-- Tabla del calendario -->
    <table>
      <!-- Encabezado de la tabla -->
      <thead>
        <tr>
          <!-- La semana empieza por el lunes como pide el ejercicio -->
          <th>Lunes</th>
          <th>Martes</th>
          <th>Miércoles</th>
          <th>Jueves</th>
          <th>Viernes</th>
          <th>Sábado</th>
          <th>Domingo</th>
        </tr>
      </thead>

      <!-- Cuerpo de la tabla -->
      <tbody>
        <?php
        // Incluimos el archivo "gestionar_cuerpo_de_la_tabla.php"
        include "gestionar_cuerpo_de_la_tabla.php";
        ?>
      </tbody>
    </table>
  </div>

</body>

</html>